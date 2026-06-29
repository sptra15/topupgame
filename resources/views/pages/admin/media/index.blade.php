@extends('layouts.admin')

@section('content')
<section class="space-y-8">
    <div class="flex flex-col gap-4 xl:flex-row xl:items-end xl:justify-between">
        <div>
            <p class="mb-3 inline-flex rounded-full border border-violet-400/30 bg-violet-500/10 px-4 py-2 text-sm font-semibold text-violet-200">
                Media Manager
            </p>

            <h1 class="text-4xl font-black text-white md:text-5xl">
                Media Library
            </h1>

            <p class="mt-3 max-w-2xl text-slate-400">
                Upload, kelola folder, salin URL media, dan siapkan aset untuk CMS, banner, game, promo, logo, serta halaman publik.
            </p>
        </div>

        <a href="{{ route('admin.cms.index') }}" class="inline-flex items-center justify-center rounded-2xl border border-white/10 bg-white/5 px-5 py-3 font-semibold text-white hover:bg-white/10">
            Buka CMS Builder
        </a>
    </div>

    @if (session('success'))
        <div class="rounded-3xl border border-emerald-400/30 bg-emerald-500/10 px-5 py-4 text-emerald-100">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="rounded-3xl border border-red-400/30 bg-red-500/10 px-5 py-4 text-red-100">
            {{ session('error') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="rounded-3xl border border-red-400/30 bg-red-500/10 px-5 py-4 text-red-100">
            <p class="font-bold">Ada input yang belum benar:</p>
            <ul class="mt-2 list-inside list-disc text-sm text-red-100/90">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-5">
        <div class="rounded-[28px] border border-white/10 bg-slate-900/80 p-6">
            <p class="text-sm text-slate-400">Total File</p>
            <p class="mt-2 text-3xl font-black text-white">{{ number_format($stats['total']) }}</p>
        </div>

        <div class="rounded-[28px] border border-white/10 bg-slate-900/80 p-6">
            <p class="text-sm text-slate-400">Image</p>
            <p class="mt-2 text-3xl font-black text-white">{{ number_format($stats['images']) }}</p>
        </div>

        <div class="rounded-[28px] border border-white/10 bg-slate-900/80 p-6">
            <p class="text-sm text-slate-400">Document</p>
            <p class="mt-2 text-3xl font-black text-white">{{ number_format($stats['documents']) }}</p>
        </div>

        <div class="rounded-[28px] border border-white/10 bg-slate-900/80 p-6">
            <p class="text-sm text-slate-400">Dipakai</p>
            <p class="mt-2 text-3xl font-black text-white">{{ number_format($stats['used']) }}</p>
        </div>

        <div class="rounded-[28px] border border-white/10 bg-slate-900/80 p-6">
            <p class="text-sm text-slate-400">Storage</p>
            <p class="mt-2 text-3xl font-black text-white">{{ $stats['size'] }}</p>
        </div>
    </div>

    <div class="grid gap-6 xl:grid-cols-3">
        <div class="rounded-[32px] border border-white/10 bg-slate-900/80 p-6 xl:col-span-2">
            <h2 class="text-2xl font-black text-white">Upload Media</h2>
            <p class="mt-2 text-sm text-slate-400">Format didukung: gambar, PDF, video, dokumen, CSV, dan TXT. Maksimal 50 MB.</p>

            <form action="{{ route('admin.media.upload') }}" method="POST" enctype="multipart/form-data" class="mt-6 grid gap-5 lg:grid-cols-2">
                @csrf

                <div class="lg:col-span-2">
                    <label class="mb-2 block text-sm font-semibold text-slate-200">File</label>
                    <input type="file" name="file" required class="w-full rounded-2xl border border-white/10 bg-slate-950 px-4 py-3 text-sm text-slate-200 file:mr-4 file:rounded-xl file:border-0 file:bg-violet-600 file:px-4 file:py-2 file:text-sm file:font-semibold file:text-white">
                </div>

                <div>
                    <label class="mb-2 block text-sm font-semibold text-slate-200">Judul</label>
                    <input type="text" name="title" value="{{ old('title') }}" placeholder="Contoh: Banner Homepage" class="w-full rounded-2xl border border-white/10 bg-slate-950 px-4 py-3 text-sm text-white placeholder:text-slate-600">
                </div>

                <div>
                    <label class="mb-2 block text-sm font-semibold text-slate-200">Folder</label>
                    <select name="media_folder_id" class="w-full rounded-2xl border border-white/10 bg-slate-950 px-4 py-3 text-sm text-white">
                        <option value="">Tanpa folder</option>
                        @foreach ($folders as $folder)
                            <option value="{{ $folder->id }}" @selected((string) old('media_folder_id') === (string) $folder->id)>
                                {{ $folder->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="lg:col-span-2">
                    <label class="mb-2 block text-sm font-semibold text-slate-200">Alt Text</label>
                    <input type="text" name="alt_text" value="{{ old('alt_text') }}" placeholder="Deskripsi singkat untuk aksesibilitas gambar" class="w-full rounded-2xl border border-white/10 bg-slate-950 px-4 py-3 text-sm text-white placeholder:text-slate-600">
                </div>

                <div class="lg:col-span-2">
                    <button class="rounded-2xl bg-violet-600 px-6 py-3 font-bold text-white hover:bg-violet-700">
                        Upload File
                    </button>
                </div>
            </form>
        </div>

        <div class="rounded-[32px] border border-white/10 bg-slate-900/80 p-6">
            <h2 class="text-2xl font-black text-white">Folder Baru</h2>
            <p class="mt-2 text-sm text-slate-400">Gunakan folder agar media CMS lebih rapi.</p>

            <form action="{{ route('admin.media.folders.store') }}" method="POST" class="mt-6 space-y-4">
                @csrf

                <div>
                    <label class="mb-2 block text-sm font-semibold text-slate-200">Nama Folder</label>
                    <input type="text" name="name" required value="{{ old('name') }}" placeholder="Homepage / Banner / Game" class="w-full rounded-2xl border border-white/10 bg-slate-950 px-4 py-3 text-sm text-white placeholder:text-slate-600">
                </div>

                <div>
                    <label class="mb-2 block text-sm font-semibold text-slate-200">Parent Folder</label>
                    <select name="parent_id" class="w-full rounded-2xl border border-white/10 bg-slate-950 px-4 py-3 text-sm text-white">
                        <option value="">Tanpa parent</option>
                        @foreach ($folders as $folder)
                            <option value="{{ $folder->id }}">{{ $folder->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="mb-2 block text-sm font-semibold text-slate-200">Deskripsi</label>
                    <textarea name="description" rows="3" placeholder="Opsional" class="w-full rounded-2xl border border-white/10 bg-slate-950 px-4 py-3 text-sm text-white placeholder:text-slate-600">{{ old('description') }}</textarea>
                </div>

                <button class="w-full rounded-2xl bg-white px-6 py-3 font-bold text-slate-950 hover:bg-slate-200">
                    Buat Folder
                </button>
            </form>
        </div>
    </div>

    <div class="rounded-[32px] border border-white/10 bg-slate-900/80 p-6">
        <form method="GET" action="{{ route('admin.media.index') }}" class="grid gap-4 lg:grid-cols-5">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama, judul, alt text..." class="rounded-2xl border border-white/10 bg-slate-950 px-4 py-3 text-sm text-white placeholder:text-slate-600 lg:col-span-2">

            <select name="folder" class="rounded-2xl border border-white/10 bg-slate-950 px-4 py-3 text-sm text-white">
                <option value="">Semua folder</option>
                <option value="none" @selected(request('folder') === 'none')>Tanpa folder</option>
                @foreach ($folders as $folder)
                    <option value="{{ $folder->id }}" @selected((string) request('folder') === (string) $folder->id)>
                        {{ $folder->name }}
                    </option>
                @endforeach
            </select>

            <select name="type" class="rounded-2xl border border-white/10 bg-slate-950 px-4 py-3 text-sm text-white">
                <option value="">Semua tipe</option>
                @foreach ($types as $value => $label)
                    <option value="{{ $value }}" @selected(request('type') === $value)>{{ $label }}</option>
                @endforeach
            </select>

            <select name="status" class="rounded-2xl border border-white/10 bg-slate-950 px-4 py-3 text-sm text-white">
                <option value="">Semua status</option>
                <option value="used" @selected(request('status') === 'used')>Dipakai</option>
                <option value="unused" @selected(request('status') === 'unused')>Tidak dipakai</option>
            </select>

            <div class="flex gap-3 lg:col-span-5">
                <button class="rounded-2xl bg-violet-600 px-5 py-3 font-bold text-white hover:bg-violet-700">
                    Filter
                </button>
                <a href="{{ route('admin.media.index') }}" class="rounded-2xl border border-white/10 px-5 py-3 font-bold text-white hover:bg-white/10">
                    Reset
                </a>
            </div>
        </form>
    </div>

    <div class="grid gap-6 xl:grid-cols-4">
        <aside class="rounded-[32px] border border-white/10 bg-slate-900/80 p-6">
            <h2 class="text-xl font-black text-white">Folder</h2>

            <div class="mt-5 space-y-3">
                @forelse ($folders as $folder)
                    <div class="rounded-2xl border border-white/10 bg-white/[0.03] p-4">
                        <div class="flex items-start justify-between gap-3">
                            <div>
                                <p class="font-bold text-white">📁 {{ $folder->name }}</p>
                                <p class="mt-1 text-xs text-slate-500">{{ $folder->files_count }} file</p>
                            </div>

                            <form action="{{ route('admin.media.folders.destroy', $folder) }}" method="POST" onsubmit="return confirm('Hapus folder ini?')">
                                @csrf
                                @method('DELETE')
                                <button class="text-xs font-bold text-red-300 hover:text-red-200">Hapus</button>
                            </form>
                        </div>
                    </div>
                @empty
                    <p class="rounded-2xl border border-dashed border-white/10 p-5 text-sm text-slate-400">
                        Belum ada folder.
                    </p>
                @endforelse
            </div>
        </aside>

        <div class="xl:col-span-3">
            <div class="grid gap-6 md:grid-cols-2 2xl:grid-cols-3">
                @forelse ($mediaFiles as $media)
                    <article class="overflow-hidden rounded-[32px] border border-white/10 bg-slate-900/80">
                        <div class="flex aspect-video items-center justify-center bg-slate-950">
                            @if ($media->type === 'image')
                                <img src="{{ $media->publicUrl() }}" alt="{{ $media->alt_text ?: $media->title }}" class="h-full w-full object-cover">
                            @elseif ($media->type === 'video')
                                <div class="text-center text-slate-400">
                                    <div class="text-5xl">🎬</div>
                                    <p class="mt-2 text-sm">Video</p>
                                </div>
                            @elseif ($media->type === 'document')
                                <div class="text-center text-slate-400">
                                    <div class="text-5xl">📄</div>
                                    <p class="mt-2 text-sm">Document</p>
                                </div>
                            @else
                                <div class="text-center text-slate-400">
                                    <div class="text-5xl">📦</div>
                                    <p class="mt-2 text-sm">File</p>
                                </div>
                            @endif
                        </div>

                        <div class="space-y-4 p-5">
                            <div>
                                <div class="flex items-start justify-between gap-3">
                                    <h3 class="line-clamp-2 font-black text-white">
                                        {{ $media->title ?: $media->original_name }}
                                    </h3>
                                    <span class="rounded-full border border-white/10 px-3 py-1 text-xs font-bold text-slate-300">
                                        {{ strtoupper($media->extension) }}
                                    </span>
                                </div>

                                <p class="mt-2 break-all text-xs text-slate-500">{{ $media->original_name }}</p>
                            </div>

                            <div class="grid grid-cols-2 gap-3 text-xs text-slate-400">
                                <div class="rounded-2xl bg-white/[0.03] p-3">
                                    <p class="text-slate-500">Folder</p>
                                    <p class="mt-1 font-semibold text-slate-200">{{ $media->folder?->name ?? 'Tanpa folder' }}</p>
                                </div>
                                <div class="rounded-2xl bg-white/[0.03] p-3">
                                    <p class="text-slate-500">Ukuran</p>
                                    <p class="mt-1 font-semibold text-slate-200">{{ $media->humanSize() }}</p>
                                </div>
                                <div class="rounded-2xl bg-white/[0.03] p-3">
                                    <p class="text-slate-500">Dimensi</p>
                                    <p class="mt-1 font-semibold text-slate-200">{{ $media->dimensionLabel() }}</p>
                                </div>
                                <div class="rounded-2xl bg-white/[0.03] p-3">
                                    <p class="text-slate-500">Status</p>
                                    <p class="mt-1 font-semibold {{ $media->is_used ? 'text-emerald-300' : 'text-amber-300' }}">
                                        {{ $media->is_used ? 'Dipakai' : 'Tidak dipakai' }}
                                    </p>
                                </div>
                            </div>

                            <div x-data="{ copied: false, url: @js($media->publicUrl()) }" class="space-y-3">
                                <input type="text" readonly :value="url" class="w-full rounded-2xl border border-white/10 bg-slate-950 px-4 py-3 text-xs text-slate-300">
                                <button type="button" x-on:click="navigator.clipboard.writeText(url); copied = true; setTimeout(() => copied = false, 1800)" class="w-full rounded-2xl border border-white/10 px-4 py-3 text-sm font-bold text-white hover:bg-white/10">
                                    <span x-show="! copied">Copy URL</span>
                                    <span x-show="copied">URL Tersalin</span>
                                </button>
                            </div>

                            <details class="rounded-2xl border border-white/10 bg-white/[0.03] p-4">
                                <summary class="cursor-pointer text-sm font-bold text-white">Edit Metadata</summary>

                                <form action="{{ route('admin.media.update', $media) }}" method="POST" class="mt-4 space-y-3">
                                    @csrf
                                    @method('PUT')

                                    <input type="text" name="title" value="{{ old('title', $media->title) }}" placeholder="Judul" class="w-full rounded-2xl border border-white/10 bg-slate-950 px-4 py-3 text-sm text-white">
                                    <input type="text" name="alt_text" value="{{ old('alt_text', $media->alt_text) }}" placeholder="Alt text" class="w-full rounded-2xl border border-white/10 bg-slate-950 px-4 py-3 text-sm text-white">

                                    <select name="media_folder_id" class="w-full rounded-2xl border border-white/10 bg-slate-950 px-4 py-3 text-sm text-white">
                                        <option value="">Tanpa folder</option>
                                        @foreach ($folders as $folder)
                                            <option value="{{ $folder->id }}" @selected((string) $media->media_folder_id === (string) $folder->id)>
                                                {{ $folder->name }}
                                            </option>
                                        @endforeach
                                    </select>

                                    <label class="flex items-center gap-3 rounded-2xl border border-white/10 bg-slate-950 px-4 py-3 text-sm text-slate-200">
                                        <input type="checkbox" name="is_used" value="1" @checked($media->is_used) class="rounded border-white/10 bg-slate-900 text-violet-600">
                                        Tandai sedang dipakai
                                    </label>

                                    <button class="w-full rounded-2xl bg-violet-600 px-4 py-3 text-sm font-bold text-white hover:bg-violet-700">
                                        Simpan
                                    </button>
                                </form>
                            </details>

                            <form action="{{ route('admin.media.destroy', $media) }}" method="POST" onsubmit="return confirm('Hapus file media ini?')">
                                @csrf
                                @method('DELETE')
                                <button class="w-full rounded-2xl border border-red-400/30 bg-red-500/10 px-4 py-3 text-sm font-bold text-red-200 hover:bg-red-500/20">
                                    Hapus Media
                                </button>
                            </form>
                        </div>
                    </article>
                @empty
                    <div class="rounded-[32px] border border-dashed border-white/10 bg-slate-900/60 p-10 text-center md:col-span-2 2xl:col-span-3">
                        <div class="text-6xl">🖼️</div>
                        <h3 class="mt-4 text-2xl font-black text-white">Belum ada media</h3>
                        <p class="mt-2 text-slate-400">Upload file pertama untuk mulai menghubungkan aset ke CMS dan katalog game.</p>
                    </div>
                @endforelse
            </div>

            <div class="mt-8">
                {{ $mediaFiles->links() }}
            </div>
        </div>
    </div>
</section>
@endsection
