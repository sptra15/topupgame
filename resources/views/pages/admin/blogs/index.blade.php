@extends('layouts.admin')

@section('content')
<section class="space-y-8">

    {{-- HEADER --}}
    <div class="flex flex-col gap-4 xl:flex-row xl:items-end xl:justify-between">
        <div>
            <p class="mb-3 inline-flex rounded-full border border-violet-400/30 bg-violet-500/10 px-4 py-2 text-sm font-semibold text-violet-200">
                Content Management
            </p>

            <h1 class="text-4xl font-black text-white md:text-5xl">
                Blog & News
            </h1>

            <p class="mt-3 max-w-3xl text-slate-400">
                Kelola artikel, berita game, tutorial, promo, update fitur, jadwal publikasi, dan SEO artikel.
            </p>
        </div>

        <div class="flex flex-col gap-3 sm:flex-row">
            <a
                href="{{ route('news') }}"
                target="_blank"
                class="inline-flex items-center justify-center rounded-2xl border border-white/10 bg-white/5 px-5 py-3 font-semibold text-white hover:bg-white/10">
                Preview News
            </a>

            <button
                type="button"
                onclick="openBlogModal('create-blog-modal')"
                class="inline-flex items-center justify-center rounded-2xl bg-violet-600 px-5 py-3 font-semibold text-white hover:bg-violet-700">
                + Tambah Artikel
            </button>
        </div>
    </div>

    {{-- ALERT --}}
    @if (session('success'))
        <div class="rounded-3xl border border-emerald-400/30 bg-emerald-500/10 px-5 py-4 text-emerald-100">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="rounded-3xl border border-red-400/30 bg-red-500/10 px-5 py-4 text-red-100">
            <p class="font-bold">Ada input yang belum benar:</p>
            <ul class="mt-2 list-inside list-disc text-sm">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>

            <p class="mt-3 text-sm text-red-100/80">
                Silakan buka kembali modal tambah/edit artikel dan perbaiki input yang bermasalah.
            </p>
        </div>
    @endif

    {{-- STATS --}}
    <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-4">
        <div class="rounded-[28px] border border-white/10 bg-slate-900/80 p-6">
            <p class="text-sm text-slate-400">Total Artikel</p>
            <p class="mt-2 text-3xl font-black text-white">
                {{ number_format($stats['total']) }}
            </p>
        </div>

        <div class="rounded-[28px] border border-white/10 bg-slate-900/80 p-6">
            <p class="text-sm text-slate-400">Published</p>
            <p class="mt-2 text-3xl font-black text-emerald-300">
                {{ number_format($stats['published']) }}
            </p>
        </div>

        <div class="rounded-[28px] border border-white/10 bg-slate-900/80 p-6">
            <p class="text-sm text-slate-400">Draft</p>
            <p class="mt-2 text-3xl font-black text-yellow-300">
                {{ number_format($stats['draft']) }}
            </p>
        </div>

        <div class="rounded-[28px] border border-white/10 bg-slate-900/80 p-6">
            <p class="text-sm text-slate-400">Featured</p>
            <p class="mt-2 text-3xl font-black text-violet-300">
                {{ number_format($stats['featured']) }}
            </p>
        </div>
    </div>

    {{-- FILTER --}}
    <div class="rounded-[32px] border border-white/10 bg-slate-900/80 p-6">
        <form
            method="GET"
            action="{{ route('admin.blogs.index') }}"
            class="grid gap-4 lg:grid-cols-5">

            <input
                type="text"
                name="search"
                value="{{ request('search') }}"
                placeholder="Cari artikel..."
                class="rounded-2xl border border-white/10 bg-slate-950 px-4 py-3 text-sm text-white placeholder:text-slate-600 lg:col-span-2">

            <select
                name="category"
                class="rounded-2xl border border-white/10 bg-slate-950 px-4 py-3 text-sm text-white">
                <option value="">Semua kategori</option>

                @foreach ($categories as $category)
                    <option
                        value="{{ $category->id }}"
                        @selected((string) request('category') === (string) $category->id)>
                        {{ $category->icon }} {{ $category->name }}
                    </option>
                @endforeach
            </select>

            <select
                name="type"
                class="rounded-2xl border border-white/10 bg-slate-950 px-4 py-3 text-sm text-white">
                <option value="">Semua tipe</option>

                @foreach ($types as $value => $label)
                    <option
                        value="{{ $value }}"
                        @selected(request('type') === $value)>
                        {{ $label }}
                    </option>
                @endforeach
            </select>

            <select
                name="status"
                class="rounded-2xl border border-white/10 bg-slate-950 px-4 py-3 text-sm text-white">
                <option value="">Semua status</option>

                @foreach ($statuses as $value => $label)
                    <option
                        value="{{ $value }}"
                        @selected(request('status') === $value)>
                        {{ $label }}
                    </option>
                @endforeach
            </select>

            <div class="flex flex-wrap gap-3 lg:col-span-5">
                <button
                    type="submit"
                    class="rounded-2xl bg-violet-600 px-5 py-3 font-bold text-white hover:bg-violet-700">
                    Filter
                </button>

                <a
                    href="{{ route('admin.blogs.index') }}"
                    class="rounded-2xl border border-white/10 px-5 py-3 font-bold text-white hover:bg-white/10">
                    Reset
                </a>
            </div>
        </form>
    </div>

    {{-- BLOG LIST --}}
    <div class="rounded-[32px] border border-white/10 bg-slate-900/80 p-6">
        <div class="mb-6 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="text-2xl font-black text-white">
                    Daftar Artikel
                </h2>

                <p class="mt-1 text-sm text-slate-400">
                    Semua aksi CRUD dilakukan melalui modal.
                </p>
            </div>

            <button
                type="button"
                onclick="openBlogModal('create-blog-modal')"
                class="rounded-2xl bg-violet-600 px-5 py-3 text-sm font-bold text-white hover:bg-violet-700">
                + Tambah Artikel
            </button>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[1100px] text-left">
                <thead>
                    <tr class="border-b border-white/10 text-xs uppercase tracking-wider text-slate-500">
                        <th class="px-4 py-4">Artikel</th>
                        <th class="px-4 py-4">Kategori</th>
                        <th class="px-4 py-4">Tipe</th>
                        <th class="px-4 py-4">Status</th>
                        <th class="px-4 py-4">Publish</th>
                        <th class="px-4 py-4">Views</th>
                        <th class="px-4 py-4 text-right">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-white/10">
                    @forelse ($blogs as $blog)
                        <tr class="text-sm">
                            <td class="px-4 py-5">
                                <div class="flex items-center gap-4">
                                    <img
                                        src="{{ $blog->thumbnailOrFallback() }}"
                                        alt="{{ $blog->title }}"
                                        class="h-16 w-24 rounded-2xl object-cover">

                                    <div class="min-w-0">
                                        <div class="flex flex-wrap items-center gap-2">
                                            <h3 class="max-w-md truncate font-black text-white">
                                                {{ $blog->title }}
                                            </h3>

                                            @if ($blog->is_featured)
                                                <span class="rounded-full border border-yellow-500/20 bg-yellow-500/10 px-2 py-1 text-[10px] font-bold text-yellow-300">
                                                    Featured
                                                </span>
                                            @endif

                                            @if (! $blog->is_public)
                                                <span class="rounded-full border border-red-500/20 bg-red-500/10 px-2 py-1 text-[10px] font-bold text-red-300">
                                                    Private
                                                </span>
                                            @endif
                                        </div>

                                        <p class="mt-1 max-w-lg truncate text-xs text-slate-500">
                                            {{ $blog->shortExcerpt(120) }}
                                        </p>

                                        <p class="mt-1 text-xs text-slate-600">
                                            /news/{{ $blog->slug }}
                                        </p>
                                    </div>
                                </div>
                            </td>

                            <td class="px-4 py-5 text-slate-300">
                                {{ $blog->category?->icon }} {{ $blog->category?->name ?? 'Tanpa kategori' }}
                            </td>

                            <td class="px-4 py-5">
                                <span class="rounded-full border border-white/10 bg-white/5 px-3 py-1.5 text-xs font-bold text-slate-300">
                                    {{ $blog->typeLabel() }}
                                </span>
                            </td>

                            <td class="px-4 py-5">
                                <span class="rounded-full border px-3 py-1.5 text-xs font-bold {{ $blog->statusClass() }}">
                                    {{ $blog->statusLabel() }}
                                </span>
                            </td>

                            <td class="px-4 py-5 text-slate-400">
                                {{ $blog->publishedDateLabel() }}
                            </td>

                            <td class="px-4 py-5 text-slate-400">
                                {{ number_format($blog->views_count) }}
                            </td>

                            <td class="px-4 py-5">
                                <div class="flex justify-end gap-2">
                                    @if ($blog->status === 'published' && $blog->is_public)
                                        <a
                                            href="{{ route('news.show', $blog->slug) }}"
                                            target="_blank"
                                            class="rounded-xl border border-white/10 px-3 py-2 text-xs font-bold text-white hover:bg-white/10">
                                            Preview
                                        </a>
                                    @endif

                                    <button
                                        type="button"
                                        onclick="openBlogModal('edit-blog-modal-{{ $blog->id }}')"
                                        class="rounded-xl bg-violet-600 px-3 py-2 text-xs font-bold text-white hover:bg-violet-700">
                                        Edit
                                    </button>

                                    <button
                                        type="button"
                                        onclick="openBlogModal('delete-blog-modal-{{ $blog->id }}')"
                                        class="rounded-xl border border-red-500/30 bg-red-500/10 px-3 py-2 text-xs font-bold text-red-200 hover:bg-red-500/20">
                                        Hapus
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-4 py-12 text-center">
                                <h3 class="text-2xl font-black text-white">
                                    Belum ada artikel
                                </h3>

                                <p class="mt-2 text-slate-400">
                                    Tambahkan artikel pertama agar halaman news mulai terisi.
                                </p>

                                <button
                                    type="button"
                                    onclick="openBlogModal('create-blog-modal')"
                                    class="mt-5 rounded-2xl bg-violet-600 px-5 py-3 font-bold text-white hover:bg-violet-700">
                                    Tambah Artikel
                                </button>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-6">
            {{ $blogs->links() }}
        </div>
    </div>
</section>

{{-- CREATE MODAL --}}
<div
    id="create-blog-modal"
    class="blog-modal fixed inset-0 z-[100] hidden overflow-y-auto bg-black/70 px-4 py-8 backdrop-blur-sm">

    <div class="mx-auto max-w-5xl rounded-[32px] border border-white/10 bg-slate-900 shadow-2xl shadow-black/50">
        <div class="flex items-start justify-between gap-4 border-b border-white/10 p-6">
            <div>
                <h2 class="text-2xl font-black text-white">
                    Tambah Artikel
                </h2>

                <p class="mt-1 text-sm text-slate-400">
                    Artikel published dan public akan tampil di halaman /news.
                </p>
            </div>

            <button
                type="button"
                onclick="closeBlogModal('create-blog-modal')"
                class="rounded-2xl border border-white/10 px-4 py-2 font-black text-white hover:bg-white/10">
                ✕
            </button>
        </div>

        <form
            action="{{ route('admin.blogs.store') }}"
            method="POST"
            class="max-h-[78vh] overflow-y-auto p-6">
            @csrf

            <div class="grid gap-5 lg:grid-cols-2">
                <div>
                    <label class="mb-2 block text-sm font-semibold text-slate-200">Judul</label>
                    <input
                        type="text"
                        name="title"
                        value="{{ old('title') }}"
                        required
                        class="w-full rounded-2xl border border-white/10 bg-slate-950 px-4 py-3 text-sm text-white">
                </div>

                <div>
                    <label class="mb-2 block text-sm font-semibold text-slate-200">Slug</label>
                    <input
                        type="text"
                        name="slug"
                        value="{{ old('slug') }}"
                        placeholder="Kosongkan untuk otomatis"
                        class="w-full rounded-2xl border border-white/10 bg-slate-950 px-4 py-3 text-sm text-white placeholder:text-slate-600">
                </div>

                <div>
                    <label class="mb-2 block text-sm font-semibold text-slate-200">Kategori</label>
                    <select
                        name="blog_category_id"
                        class="w-full rounded-2xl border border-white/10 bg-slate-950 px-4 py-3 text-sm text-white">
                        <option value="">Tanpa kategori</option>

                        @foreach ($categories as $category)
                            <option
                                value="{{ $category->id }}"
                                @selected((string) old('blog_category_id') === (string) $category->id)>
                                {{ $category->icon }} {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="mb-2 block text-sm font-semibold text-slate-200">Tipe</label>
                    <select
                        name="type"
                        class="w-full rounded-2xl border border-white/10 bg-slate-950 px-4 py-3 text-sm text-white">
                        @foreach ($types as $value => $label)
                            <option value="{{ $value }}" @selected(old('type', 'news') === $value)>
                                {{ $label }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="mb-2 block text-sm font-semibold text-slate-200">Status</label>
                    <select
                        name="status"
                        class="w-full rounded-2xl border border-white/10 bg-slate-950 px-4 py-3 text-sm text-white">
                        @foreach ($statuses as $value => $label)
                            <option value="{{ $value }}" @selected(old('status', 'draft') === $value)>
                                {{ $label }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="mb-2 block text-sm font-semibold text-slate-200">Thumbnail URL</label>
                    <input
                        type="text"
                        name="thumbnail_url"
                        value="{{ old('thumbnail_url') }}"
                        placeholder="Bisa pakai URL dari Media Manager"
                        class="w-full rounded-2xl border border-white/10 bg-slate-950 px-4 py-3 text-sm text-white placeholder:text-slate-600">
                </div>

                <div class="lg:col-span-2">
                    <label class="mb-2 block text-sm font-semibold text-slate-200">Excerpt</label>
                    <textarea
                        name="excerpt"
                        rows="3"
                        class="w-full rounded-2xl border border-white/10 bg-slate-950 px-4 py-3 text-sm text-white">{{ old('excerpt') }}</textarea>
                </div>

                <div class="lg:col-span-2">
                    <label class="mb-2 block text-sm font-semibold text-slate-200">Content</label>
                    <textarea
                        name="content"
                        rows="9"
                        required
                        class="w-full rounded-2xl border border-white/10 bg-slate-950 px-4 py-3 text-sm text-white">{{ old('content') }}</textarea>
                </div>

                <div>
                    <label class="mb-2 block text-sm font-semibold text-slate-200">Published At</label>
                    <input
                        type="datetime-local"
                        name="published_at"
                        value="{{ old('published_at') }}"
                        class="w-full rounded-2xl border border-white/10 bg-slate-950 px-4 py-3 text-sm text-white">
                </div>

                <div>
                    <label class="mb-2 block text-sm font-semibold text-slate-200">Scheduled At</label>
                    <input
                        type="datetime-local"
                        name="scheduled_at"
                        value="{{ old('scheduled_at') }}"
                        class="w-full rounded-2xl border border-white/10 bg-slate-950 px-4 py-3 text-sm text-white">
                </div>

                <div>
                    <label class="mb-2 block text-sm font-semibold text-slate-200">Reading Time</label>
                    <input
                        type="number"
                        name="reading_time_minutes"
                        min="1"
                        max="60"
                        value="{{ old('reading_time_minutes', 3) }}"
                        class="w-full rounded-2xl border border-white/10 bg-slate-950 px-4 py-3 text-sm text-white">
                </div>

                <div class="flex flex-wrap items-end gap-4">
                    <label class="flex items-center gap-3 rounded-2xl border border-white/10 bg-slate-950 px-4 py-3 text-sm text-slate-200">
                        <input
                            type="checkbox"
                            name="is_featured"
                            value="1"
                            @checked(old('is_featured'))
                            class="rounded border-white/10 bg-slate-900 text-violet-600">
                        Featured
                    </label>

                    <label class="flex items-center gap-3 rounded-2xl border border-white/10 bg-slate-950 px-4 py-3 text-sm text-slate-200">
                        <input
                            type="checkbox"
                            name="is_public"
                            value="1"
                            @checked(old('is_public', true))
                            class="rounded border-white/10 bg-slate-900 text-violet-600">
                        Public
                    </label>
                </div>

                <div>
                    <label class="mb-2 block text-sm font-semibold text-slate-200">SEO Title</label>
                    <input
                        type="text"
                        name="seo_title"
                        value="{{ old('seo_title') }}"
                        class="w-full rounded-2xl border border-white/10 bg-slate-950 px-4 py-3 text-sm text-white">
                </div>

                <div>
                    <label class="mb-2 block text-sm font-semibold text-slate-200">SEO Keywords</label>
                    <input
                        type="text"
                        name="seo_keywords"
                        value="{{ old('seo_keywords') }}"
                        class="w-full rounded-2xl border border-white/10 bg-slate-950 px-4 py-3 text-sm text-white">
                </div>

                <div class="lg:col-span-2">
                    <label class="mb-2 block text-sm font-semibold text-slate-200">SEO Description</label>
                    <textarea
                        name="seo_description"
                        rows="3"
                        class="w-full rounded-2xl border border-white/10 bg-slate-950 px-4 py-3 text-sm text-white">{{ old('seo_description') }}</textarea>
                </div>
            </div>

            <div class="sticky bottom-0 -mx-6 mt-6 flex flex-col gap-3 border-t border-white/10 bg-slate-900/95 p-6 sm:flex-row sm:justify-end">
                <button
                    type="button"
                    onclick="closeBlogModal('create-blog-modal')"
                    class="rounded-2xl border border-white/10 px-6 py-3 font-bold text-white hover:bg-white/10">
                    Batal
                </button>

                <button
                    type="submit"
                    class="rounded-2xl bg-violet-600 px-6 py-3 font-bold text-white hover:bg-violet-700">
                    Simpan Artikel
                </button>
            </div>
        </form>
    </div>
</div>

{{-- EDIT & DELETE MODALS --}}
@foreach ($blogs as $blog)

    {{-- EDIT MODAL --}}
    <div
        id="edit-blog-modal-{{ $blog->id }}"
        class="blog-modal fixed inset-0 z-[100] hidden overflow-y-auto bg-black/70 px-4 py-8 backdrop-blur-sm">

        <div class="mx-auto max-w-5xl rounded-[32px] border border-white/10 bg-slate-900 shadow-2xl shadow-black/50">
            <div class="flex items-start justify-between gap-4 border-b border-white/10 p-6">
                <div>
                    <h2 class="text-2xl font-black text-white">
                        Edit Artikel
                    </h2>

                    <p class="mt-1 max-w-2xl truncate text-sm text-slate-400">
                        {{ $blog->title }}
                    </p>
                </div>

                <button
                    type="button"
                    onclick="closeBlogModal('edit-blog-modal-{{ $blog->id }}')"
                    class="rounded-2xl border border-white/10 px-4 py-2 font-black text-white hover:bg-white/10">
                    ✕
                </button>
            </div>

            <form
                action="{{ route('admin.blogs.update', $blog) }}"
                method="POST"
                class="max-h-[78vh] overflow-y-auto p-6">
                @csrf
                @method('PUT')

                <div class="grid gap-5 lg:grid-cols-2">
                    <div>
                        <label class="mb-2 block text-sm font-semibold text-slate-200">Judul</label>
                        <input
                            type="text"
                            name="title"
                            value="{{ $blog->title }}"
                            required
                            class="w-full rounded-2xl border border-white/10 bg-slate-950 px-4 py-3 text-sm text-white">
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-semibold text-slate-200">Slug</label>
                        <input
                            type="text"
                            name="slug"
                            value="{{ $blog->slug }}"
                            class="w-full rounded-2xl border border-white/10 bg-slate-950 px-4 py-3 text-sm text-white">
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-semibold text-slate-200">Kategori</label>
                        <select
                            name="blog_category_id"
                            class="w-full rounded-2xl border border-white/10 bg-slate-950 px-4 py-3 text-sm text-white">
                            <option value="">Tanpa kategori</option>

                            @foreach ($categories as $category)
                                <option
                                    value="{{ $category->id }}"
                                    @selected((string) $blog->blog_category_id === (string) $category->id)>
                                    {{ $category->icon }} {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-semibold text-slate-200">Tipe</label>
                        <select
                            name="type"
                            class="w-full rounded-2xl border border-white/10 bg-slate-950 px-4 py-3 text-sm text-white">
                            @foreach ($types as $value => $label)
                                <option value="{{ $value }}" @selected($blog->type === $value)>
                                    {{ $label }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-semibold text-slate-200">Status</label>
                        <select
                            name="status"
                            class="w-full rounded-2xl border border-white/10 bg-slate-950 px-4 py-3 text-sm text-white">
                            @foreach ($statuses as $value => $label)
                                <option value="{{ $value }}" @selected($blog->status === $value)>
                                    {{ $label }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-semibold text-slate-200">Thumbnail URL</label>
                        <input
                            type="text"
                            name="thumbnail_url"
                            value="{{ $blog->thumbnail_url }}"
                            placeholder="Bisa pakai URL dari Media Manager"
                            class="w-full rounded-2xl border border-white/10 bg-slate-950 px-4 py-3 text-sm text-white placeholder:text-slate-600">
                    </div>

                    <div class="lg:col-span-2">
                        <label class="mb-2 block text-sm font-semibold text-slate-200">Excerpt</label>
                        <textarea
                            name="excerpt"
                            rows="3"
                            class="w-full rounded-2xl border border-white/10 bg-slate-950 px-4 py-3 text-sm text-white">{{ $blog->excerpt }}</textarea>
                    </div>

                    <div class="lg:col-span-2">
                        <label class="mb-2 block text-sm font-semibold text-slate-200">Content</label>
                        <textarea
                            name="content"
                            rows="9"
                            required
                            class="w-full rounded-2xl border border-white/10 bg-slate-950 px-4 py-3 text-sm text-white">{{ $blog->content }}</textarea>
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-semibold text-slate-200">Published At</label>
                        <input
                            type="datetime-local"
                            name="published_at"
                            value="{{ $blog->published_at?->format('Y-m-d\TH:i') }}"
                            class="w-full rounded-2xl border border-white/10 bg-slate-950 px-4 py-3 text-sm text-white">
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-semibold text-slate-200">Scheduled At</label>
                        <input
                            type="datetime-local"
                            name="scheduled_at"
                            value="{{ $blog->scheduled_at?->format('Y-m-d\TH:i') }}"
                            class="w-full rounded-2xl border border-white/10 bg-slate-950 px-4 py-3 text-sm text-white">
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-semibold text-slate-200">Reading Time</label>
                        <input
                            type="number"
                            name="reading_time_minutes"
                            min="1"
                            max="60"
                            value="{{ $blog->reading_time_minutes }}"
                            class="w-full rounded-2xl border border-white/10 bg-slate-950 px-4 py-3 text-sm text-white">
                    </div>

                    <div class="flex flex-wrap items-end gap-4">
                        <label class="flex items-center gap-3 rounded-2xl border border-white/10 bg-slate-950 px-4 py-3 text-sm text-slate-200">
                            <input
                                type="checkbox"
                                name="is_featured"
                                value="1"
                                @checked($blog->is_featured)
                                class="rounded border-white/10 bg-slate-900 text-violet-600">
                            Featured
                        </label>

                        <label class="flex items-center gap-3 rounded-2xl border border-white/10 bg-slate-950 px-4 py-3 text-sm text-slate-200">
                            <input
                                type="checkbox"
                                name="is_public"
                                value="1"
                                @checked($blog->is_public)
                                class="rounded border-white/10 bg-slate-900 text-violet-600">
                            Public
                        </label>
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-semibold text-slate-200">SEO Title</label>
                        <input
                            type="text"
                            name="seo_title"
                            value="{{ $blog->seo_title }}"
                            class="w-full rounded-2xl border border-white/10 bg-slate-950 px-4 py-3 text-sm text-white">
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-semibold text-slate-200">SEO Keywords</label>
                        <input
                            type="text"
                            name="seo_keywords"
                            value="{{ $blog->seo_keywords }}"
                            class="w-full rounded-2xl border border-white/10 bg-slate-950 px-4 py-3 text-sm text-white">
                    </div>

                    <div class="lg:col-span-2">
                        <label class="mb-2 block text-sm font-semibold text-slate-200">SEO Description</label>
                        <textarea
                            name="seo_description"
                            rows="3"
                            class="w-full rounded-2xl border border-white/10 bg-slate-950 px-4 py-3 text-sm text-white">{{ $blog->seo_description }}</textarea>
                    </div>
                </div>

                <div class="sticky bottom-0 -mx-6 mt-6 flex flex-col gap-3 border-t border-white/10 bg-slate-900/95 p-6 sm:flex-row sm:justify-end">
                    <button
                        type="button"
                        onclick="closeBlogModal('edit-blog-modal-{{ $blog->id }}')"
                        class="rounded-2xl border border-white/10 px-6 py-3 font-bold text-white hover:bg-white/10">
                        Batal
                    </button>

                    <button
                        type="submit"
                        class="rounded-2xl bg-violet-600 px-6 py-3 font-bold text-white hover:bg-violet-700">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- DELETE MODAL --}}
    <div
        id="delete-blog-modal-{{ $blog->id }}"
        class="blog-modal fixed inset-0 z-[100] hidden overflow-y-auto bg-black/70 px-4 py-8 backdrop-blur-sm">

        <div class="mx-auto max-w-xl rounded-[32px] border border-white/10 bg-slate-900 p-6 shadow-2xl shadow-black/50">
            <div class="flex items-start gap-4">
                <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-3xl border border-red-400/20 bg-red-500/10 text-2xl">
                    ⚠️
                </div>

                <div class="min-w-0">
                    <h2 class="text-2xl font-black text-white">
                        Hapus Artikel?
                    </h2>

                    <p class="mt-2 text-sm leading-relaxed text-slate-400">
                        Artikel <span class="font-bold text-white">“{{ $blog->title }}”</span> akan dipindahkan ke soft delete.
                    </p>
                </div>
            </div>

            <div class="mt-6 flex flex-col gap-3 sm:flex-row sm:justify-end">
                <button
                    type="button"
                    onclick="closeBlogModal('delete-blog-modal-{{ $blog->id }}')"
                    class="rounded-2xl border border-white/10 px-6 py-3 font-bold text-white hover:bg-white/10">
                    Batal
                </button>

                <form
                    action="{{ route('admin.blogs.destroy', $blog) }}"
                    method="POST">
                    @csrf
                    @method('DELETE')

                    <button
                        type="submit"
                        class="w-full rounded-2xl bg-red-600 px-6 py-3 font-bold text-white hover:bg-red-700">
                        Ya, Hapus
                    </button>
                </form>
            </div>
        </div>
    </div>
@endforeach

<script>
    function openBlogModal(id) {
        const modal = document.getElementById(id);

        if (!modal) {
            return;
        }

        modal.classList.remove('hidden');
        document.body.classList.add('overflow-hidden');
    }

    function closeBlogModal(id) {
        const modal = document.getElementById(id);

        if (!modal) {
            return;
        }

        modal.classList.add('hidden');

        const openedModal = document.querySelector('.blog-modal:not(.hidden)');

        if (!openedModal) {
            document.body.classList.remove('overflow-hidden');
        }
    }

    document.addEventListener('keydown', function (event) {
        if (event.key !== 'Escape') {
            return;
        }

        document.querySelectorAll('.blog-modal').forEach(function (modal) {
            modal.classList.add('hidden');
        });

        document.body.classList.remove('overflow-hidden');
    });
</script>
@endsection
