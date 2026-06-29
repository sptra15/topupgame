@extends('layouts.public')

@section('content')
<section class="py-12 lg:py-20">
    <div class="mx-auto max-w-7xl px-4">

        <div class="relative mb-10 overflow-hidden rounded-[36px] border border-white/10 bg-slate-900 p-6 sm:p-10 lg:mb-14 lg:p-14">
            <div class="absolute -right-24 -top-24 h-80 w-80 rounded-full bg-cyan-500/20 blur-3xl"></div>
            <div class="absolute -left-24 -bottom-24 h-80 w-80 rounded-full bg-violet-600/10 blur-3xl"></div>

            <div class="relative z-10 max-w-4xl">
                <span class="mb-6 inline-flex rounded-full border border-cyan-500/20 bg-cyan-500/10 px-5 py-3 text-cyan-400">
                    News & Updates
                </span>

                <h1 class="mb-6 text-4xl font-black text-white sm:text-5xl lg:text-7xl">
                    Berita dan Update Game
                </h1>

                <p class="max-w-2xl text-base leading-relaxed text-gray-400 sm:text-lg">
                    Baca update promo, event game, tips top up, tutorial transaksi, dan informasi terbaru.
                </p>
            </div>
        </div>

        <div class="mb-10 rounded-[28px] border border-white/10 bg-slate-900 p-5 sm:rounded-[36px] sm:p-6">
            <form method="GET" action="{{ route('news') }}" class="grid grid-cols-1 gap-5 md:grid-cols-4">
                <div class="md:col-span-2">
                    <label class="mb-3 block font-semibold text-white">
                        Search News
                    </label>

                    <input
                        type="text"
                        name="search"
                        value="{{ request('search') }}"
                        placeholder="Cari artikel, promo, event, atau tutorial..."
                        class="w-full rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-white transition focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">
                </div>

                <div>
                    <label class="mb-3 block font-semibold text-white">
                        Category
                    </label>

                    <select name="category" class="w-full rounded-2xl border border-white/10 bg-slate-950 px-5 py-4 text-white">
                        <option value="">Semua Category</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->slug }}" @selected(request('category') === $category->slug)>
                                {{ $category->icon }} {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="mb-3 block font-semibold text-white">
                        Type
                    </label>

                    <select name="type" class="w-full rounded-2xl border border-white/10 bg-slate-950 px-5 py-4 text-white">
                        <option value="">Semua Type</option>
                        <option value="news" @selected(request('type') === 'news')>News</option>
                        <option value="tutorial" @selected(request('type') === 'tutorial')>Tutorial</option>
                        <option value="promo" @selected(request('type') === 'promo')>Promo</option>
                        <option value="announcement" @selected(request('type') === 'announcement')>Announcement</option>
                        <option value="update" @selected(request('type') === 'update')>Update</option>
                    </select>
                </div>

                <div class="flex gap-3 md:col-span-4">
                    <button class="rounded-2xl bg-violet-600 px-6 py-3 font-bold text-white hover:bg-violet-700">
                        Filter
                    </button>

                    <a href="{{ route('news') }}" class="rounded-2xl border border-white/10 px-6 py-3 font-bold text-white hover:bg-white/10">
                        Reset
                    </a>
                </div>
            </form>
        </div>

        @if ($featuredBlog)
            <div class="mb-12 grid grid-cols-1 gap-8 lg:grid-cols-2">
                <article class="relative min-h-[420px] overflow-hidden rounded-[32px] border border-white/10 bg-slate-900">
                    <img src="{{ $featuredBlog->thumbnailOrFallback() }}" alt="{{ $featuredBlog->title }}" class="absolute inset-0 h-full w-full object-cover">
                    <div class="absolute inset-0 bg-gradient-to-t from-slate-950 via-slate-950/60 to-transparent"></div>

                    <div class="relative z-10 flex h-full min-h-[420px] flex-col justify-end p-6 sm:p-8">
                        <span class="mb-5 inline-flex w-fit rounded-full bg-violet-600 px-4 py-2 text-sm font-semibold text-white">
                            Featured
                        </span>

                        <h2 class="mb-4 text-3xl font-black text-white sm:text-4xl lg:text-5xl">
                            {{ $featuredBlog->title }}
                        </h2>

                        <p class="mb-6 max-w-2xl leading-relaxed text-gray-300">
                            {{ $featuredBlog->shortExcerpt(170) }}
                        </p>

                        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:gap-6">
                            <a href="{{ route('news.show', $featuredBlog->slug) }}" class="rounded-2xl bg-violet-600 px-6 py-4 text-center font-bold text-white transition hover:bg-violet-700">
                                Baca Artikel
                            </a>

                            <span class="text-sm text-gray-400">
                                {{ $featuredBlog->publishedDateLabel() }} • {{ $featuredBlog->readingTimeLabel() }}
                            </span>
                        </div>
                    </div>
                </article>

                <div class="space-y-6">
                    @foreach ($featuredBlogs as $item)
                        <a href="{{ route('news.show', $item->slug) }}" class="flex gap-5 rounded-[28px] border border-white/10 bg-slate-900 p-5 transition hover:-translate-y-1 hover:border-violet-500/50">
                            <div class="flex h-16 w-16 shrink-0 items-center justify-center rounded-2xl bg-violet-500/20 text-3xl">
                                {{ $item->category?->icon ?? '📰' }}
                            </div>

                            <div class="min-w-0">
                                <span class="text-sm font-semibold text-violet-400">
                                    {{ $item->category?->name ?? $item->typeLabel() }}
                                </span>

                                <h3 class="mt-2 text-xl font-black text-white sm:text-2xl">
                                    {{ $item->title }}
                                </h3>

                                <p class="mt-2 text-sm leading-relaxed text-gray-400">
                                    {{ $item->shortExcerpt(120) }}
                                </p>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>
        @endif

        <div class="mb-10 overflow-x-auto">
            <div class="flex min-w-max items-center gap-3">
                <a href="{{ route('news') }}" class="rounded-2xl border px-5 py-3 transition {{ request('category') ? 'border-white/10 bg-white/5 text-gray-300 hover:bg-white/10' : 'border-violet-600 bg-violet-600 text-white' }}">
                    Semua
                </a>

                @foreach ($categories as $category)
                    <a href="{{ route('news', ['category' => $category->slug]) }}" class="rounded-2xl border px-5 py-3 transition {{ request('category') === $category->slug ? 'border-violet-600 bg-violet-600 text-white' : 'border-white/10 bg-white/5 text-gray-300 hover:bg-white/10' }}">
                        {{ $category->icon }} {{ $category->name }}
                    </a>
                @endforeach
            </div>
        </div>

        <div class="grid grid-cols-1 gap-6 md:grid-cols-2 xl:grid-cols-3">
            @forelse ($blogs as $blog)
                <article class="group overflow-hidden rounded-[28px] border border-white/10 bg-slate-900 transition hover:-translate-y-1 hover:border-violet-500/50">
                    <a href="{{ route('news.show', $blog->slug) }}" class="block">
                        <div class="relative h-56 overflow-hidden">
                            <img src="{{ $blog->thumbnailOrFallback() }}" alt="{{ $blog->title }}" class="h-full w-full object-cover transition group-hover:scale-105">
                            <div class="absolute left-4 top-4 rounded-full border border-white/10 bg-black/40 px-3 py-1.5 text-xs font-bold text-white backdrop-blur">
                                {{ $blog->category?->name ?? $blog->typeLabel() }}
                            </div>
                        </div>

                        <div class="p-5">
                            <div class="mb-3 flex items-center justify-between gap-3 text-xs text-gray-500">
                                <span>{{ $blog->publishedDateLabel() }}</span>
                                <span>{{ $blog->readingTimeLabel() }}</span>
                            </div>

                            <h2 class="line-clamp-2 text-xl font-black text-white">
                                {{ $blog->title }}
                            </h2>

                            <p class="mt-3 line-clamp-3 text-sm leading-relaxed text-gray-400">
                                {{ $blog->shortExcerpt(140) }}
                            </p>

                            <div class="mt-5 text-sm font-black text-violet-300">
                                Baca Selengkapnya →
                            </div>
                        </div>
                    </a>
                </article>
            @empty
                <div class="rounded-[32px] border border-dashed border-white/10 bg-slate-900/60 p-10 text-center md:col-span-2 xl:col-span-3">
                    <h2 class="text-2xl font-black text-white">Belum ada artikel</h2>
                    <p class="mt-2 text-gray-400">Artikel published dan public akan tampil di halaman ini.</p>
                </div>
            @endforelse
        </div>

        <div class="mt-10">
            {{ $blogs->links() }}
        </div>
    </div>
</section>
@endsection