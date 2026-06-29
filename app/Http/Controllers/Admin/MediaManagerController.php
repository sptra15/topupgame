<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreMediaFileRequest;
use App\Http\Requests\Admin\StoreMediaFolderRequest;
use App\Http\Requests\Admin\UpdateMediaFileRequest;
use App\Http\Requests\Admin\UpdateMediaFolderRequest;
use App\Models\MediaFile;
use App\Models\MediaFolder;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class MediaManagerController extends Controller
{
    /**
     * Menampilkan media manager admin.
     */
    public function index(Request $request): View
    {
        $query = MediaFile::query()
            ->with([
                'folder',
                'uploader',
            ])
            ->when($request->filled('search'), function (Builder $query) use ($request): void {
                $keyword = trim($request->string('search')->toString());

                $query->where(function (Builder $query) use ($keyword): void {
                    $query
                        ->where('title', 'like', "%{$keyword}%")
                        ->orWhere('original_name', 'like', "%{$keyword}%")
                        ->orWhere('file_name', 'like', "%{$keyword}%")
                        ->orWhere('alt_text', 'like', "%{$keyword}%");
                });
            })
            ->when($request->filled('type'), function (Builder $query) use ($request): void {
                $query->type($request->string('type')->toString());
            })
            ->when($request->filled('folder'), function (Builder $query) use ($request): void {
                $query->folder($request->input('folder'));
            })
            ->when($request->filled('status'), function (Builder $query) use ($request): void {
                if ($request->string('status')->toString() === 'used') {
                    $query->where('is_used', true);
                }

                if ($request->string('status')->toString() === 'unused') {
                    $query->where('is_used', false);
                }
            })
            ->latest('id');

        $mediaFiles = $query
            ->paginate(18)
            ->withQueryString();

        $folders = MediaFolder::query()
            ->withCount('files')
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        $stats = [
            'total' => MediaFile::query()->count(),
            'images' => MediaFile::query()->where('type', MediaFile::TYPE_IMAGE)->count(),
            'documents' => MediaFile::query()->where('type', MediaFile::TYPE_DOCUMENT)->count(),
            'used' => MediaFile::query()->where('is_used', true)->count(),
            'size' => $this->humanBytes((int) MediaFile::query()->sum('size_bytes')),
        ];

        return view('pages.admin.media.index', [
            'mediaFiles' => $mediaFiles,
            'folders' => $folders,
            'stats' => $stats,
            'types' => [
                MediaFile::TYPE_IMAGE => 'Image',
                MediaFile::TYPE_VIDEO => 'Video',
                MediaFile::TYPE_DOCUMENT => 'Document',
                MediaFile::TYPE_OTHER => 'Other',
            ],
        ]);
    }

    /**
     * Membuat folder media.
     */
    public function storeFolder(StoreMediaFolderRequest $request): RedirectResponse
    {
        $payload = $request->validated();
        $name = trim((string) $payload['name']);

        MediaFolder::query()->create([
            'parent_id' => $payload['parent_id'] ?? null,
            'name' => $name,
            'slug' => $this->uniqueFolderSlug($name),
            'description' => $payload['description'] ?? null,
            'sort_order' => (int) ($payload['sort_order'] ?? 0),
        ]);

        return back()->with('success', 'Folder media berhasil dibuat.');
    }

    /**
     * Update folder media.
     */
    public function updateFolder(
        UpdateMediaFolderRequest $request,
        MediaFolder $mediaFolder
    ): RedirectResponse {
        $payload = $request->validated();

        $mediaFolder->update([
            'parent_id' => $payload['parent_id'] ?? null,
            'name' => trim((string) $payload['name']),
            'description' => $payload['description'] ?? null,
            'sort_order' => (int) ($payload['sort_order'] ?? 0),
        ]);

        return back()->with('success', 'Folder media berhasil diperbarui.');
    }

    /**
     * Hapus folder kosong.
     */
    public function destroyFolder(MediaFolder $mediaFolder): RedirectResponse
    {
        abort_unless(request()->user()?->can('media.delete'), 403);

        if ($mediaFolder->files()->exists() || $mediaFolder->children()->exists()) {
            return back()->with('error', 'Folder tidak bisa dihapus karena masih berisi file atau subfolder.');
        }

        $mediaFolder->delete();

        return back()->with('success', 'Folder media berhasil dihapus.');
    }

    /**
     * Upload file media.
     */
    public function upload(StoreMediaFileRequest $request): RedirectResponse
    {
        $uploadedFile = $request->file('file');
        $folder = $request->filled('media_folder_id')
            ? MediaFolder::query()->find($request->integer('media_folder_id'))
            : null;

        $extension = Str::lower($uploadedFile->getClientOriginalExtension());
        $baseName = Str::slug(pathinfo($uploadedFile->getClientOriginalName(), PATHINFO_FILENAME));
        $fileName = ($baseName ?: 'media').'-'.Str::lower(Str::random(10)).'.'.$extension;
        $directory = $folder
            ? 'media/'.$folder->slug
            : 'media/uncategorized';

        $path = $uploadedFile->storeAs($directory, $fileName, 'public');
        $mimeType = $uploadedFile->getMimeType();
        $dimensions = $this->imageDimensions($uploadedFile->getRealPath(), $extension);

        MediaFile::query()->create([
            'media_folder_id' => $folder?->id,
            'uploaded_by' => $request->user()?->id,
            'disk' => 'public',
            'title' => filled($request->input('title'))
                ? trim((string) $request->input('title'))
                : pathinfo($uploadedFile->getClientOriginalName(), PATHINFO_FILENAME),
            'original_name' => $uploadedFile->getClientOriginalName(),
            'file_name' => $fileName,
            'path' => $path,
            'url' => $this->publicStorageUrl($path),
            'mime_type' => $mimeType,
            'extension' => $extension,
            'type' => $this->detectType($mimeType, $extension),
            'size_bytes' => $uploadedFile->getSize() ?: 0,
            'width' => $dimensions['width'],
            'height' => $dimensions['height'],
            'alt_text' => filled($request->input('alt_text'))
                ? trim((string) $request->input('alt_text'))
                : null,
            'is_used' => false,
            'metadata_json' => [
                'uploaded_ip' => $request->ip(),
                'user_agent' => Str::limit((string) $request->userAgent(), 255, ''),
            ],
        ]);

        return back()->with('success', 'File media berhasil diupload.');
    }

    /**
     * Update metadata file media.
     */
    public function update(
        UpdateMediaFileRequest $request,
        MediaFile $mediaFile
    ): RedirectResponse {
        $payload = $request->validated();

        $mediaFile->update([
            'media_folder_id' => $payload['media_folder_id'] ?? null,
            'title' => filled($payload['title'] ?? null)
                ? trim((string) $payload['title'])
                : null,
            'alt_text' => filled($payload['alt_text'] ?? null)
                ? trim((string) $payload['alt_text'])
                : null,
            'is_used' => (bool) ($payload['is_used'] ?? false),
        ]);

        return back()->with('success', 'Metadata media berhasil diperbarui.');
    }

    /**
     * Hapus file media dari storage dan database.
     */
    public function destroy(MediaFile $mediaFile): RedirectResponse
    {
        abort_unless(request()->user()?->can('media.delete'), 403);

        if ($mediaFile->is_used) {
            return back()->with('error', 'Media sedang digunakan. Tandai sebagai tidak digunakan sebelum menghapus.');
        }

        if (Storage::disk($mediaFile->disk ?: 'public')->exists($mediaFile->path)) {
            Storage::disk($mediaFile->disk ?: 'public')->delete($mediaFile->path);
        }

        $mediaFile->delete();

        return back()->with('success', 'File media berhasil dihapus.');
    }

    private function uniqueFolderSlug(string $name): string
    {
        $baseSlug = Str::slug($name) ?: 'folder';
        $slug = $baseSlug;
        $counter = 2;

        while (MediaFolder::query()->where('slug', $slug)->exists()) {
            $slug = $baseSlug.'-'.$counter;
            $counter++;
        }

        return $slug;
    }

    /**
     * @return array{width: int|null, height: int|null}
     */
    private function imageDimensions(?string $realPath, string $extension): array
    {
        if (! $realPath || in_array($extension, ['svg'], true)) {
            return [
                'width' => null,
                'height' => null,
            ];
        }

        $size = @getimagesize($realPath);

        if (! is_array($size)) {
            return [
                'width' => null,
                'height' => null,
            ];
        }

        return [
            'width' => (int) ($size[0] ?? 0) ?: null,
            'height' => (int) ($size[1] ?? 0) ?: null,
        ];
    }

    private function detectType(?string $mimeType, string $extension): string
    {
        $mimeType = (string) $mimeType;

        if (Str::startsWith($mimeType, 'image/')) {
            return MediaFile::TYPE_IMAGE;
        }

        if (Str::startsWith($mimeType, 'video/')) {
            return MediaFile::TYPE_VIDEO;
        }

        if (in_array($extension, ['pdf', 'doc', 'docx', 'xls', 'xlsx', 'csv', 'txt'], true)) {
            return MediaFile::TYPE_DOCUMENT;
        }

        return MediaFile::TYPE_OTHER;
    }

    private function humanBytes(int $bytes): string
    {
        if ($bytes >= 1073741824) {
            return number_format($bytes / 1073741824, 2, ',', '.').' GB';
        }

        if ($bytes >= 1048576) {
            return number_format($bytes / 1048576, 2, ',', '.').' MB';
        }

        if ($bytes >= 1024) {
            return number_format($bytes / 1024, 2, ',', '.').' KB';
        }

        return $bytes.' B';
    }

    private function publicStorageUrl(string $path): string
    {
        return asset('storage/'.ltrim($path, '/'));
    }
}
