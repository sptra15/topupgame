@extends('layouts.public')

@section('content')
<section class="py-12 lg:py-20">
    <div class="mx-auto max-w-5xl px-4">

        <a href="{{ route('news') }}" class="mb-8 inline-flex rounded-2xl border border-white/10 bg-white/5 px-5 py-3 font-bold text-white hover:bg-white/10">
            ← Kembali ke News
        </a>

        <article class="overflow-hidden rounded-[36px] border border-white/10 bg-slate-900">
            <img src="{{ $blog->thumbnailOrFallback() }}" alt="{{ $blog->title }}" class="h-72 w-full object-cover lg:h-[420px]">

            <div class="p-6 sm:p-8 lg:p-10">
                <div class="mb-5 flex flex-wrap items-center gap-3">
                    <span class="rounded-full border px-4 py-2 text-xs font-black {{ $blog->category?->color_class ?? 'border-violet-500/20 bg-violet-500/10 text-violet-300' }}">
                        {{ $blog->category?->icon ?? '📰' }} {{ $blog->category?->name ?? $blog->typeLabel() }}
                    </span>

                    <span class="rounded-full border border-white/10 bg-white/5 px-4 py-2 text-xs font-black text-slate-300">
                        {{ $blog->publishedDateLabel() }}
                    </span>

                    <span class="rounded-full border border-white/10 bg-white/5 px-4 py-2 text-xs font-black text-slate-300">
                        {{ $blog->readingTimeLabel() }}
                    </span>

                    <span class="rounded-full border border-white/10 bg-white/5 px-4 py-2 text-xs font-black text-slate-300">
                        👁 {{ number_format($blog->views_count) }} views
                    </span>
                </div>

                <h1 class="text-4xl font-black leading-tight text-white sm:text-5xl">
                    {{ $blog->title }}
                </h1>

                @if ($blog->excerpt)
                    <p class="mt-5 text-lg leading-relaxed text-gray-300">
                        {{ $blog->excerpt }}
                    </p>
                @endif

                <div class="mt-8 border-t border-white/10 pt-8">
                    <div class="prose prose-invert max-w-none prose-p:leading-8 prose-p:text-gray-300 prose-headings:text-white prose-a:text-violet-300">
                        {!! nl2br(e($blog->content)) !!}
                    </div>
                </div>
            </div>
        </article>

        @if ($relatedBlogs->count() > 0)
            <div class="mt-14">
                <h2 class="text-3xl font-black text-white">
                    Artikel Terkait
                </h2>

                <div class="mt-6 grid gap-5 md:grid-cols-3">
                    @foreach ($relatedBlogs as $related)
                        <a href="{{ route('news.show', $related->slug) }}" class="overflow-hidden rounded-[28px] border border-white/10 bg-slate-900 transition hover:-translate-y-1 hover:border-violet-500/50">
                            <img src="{{ $related->thumbnailOrFallback() }}" alt="{{ $related->title }}" class="h-40 w-full object-cover">

                            <div class="p-5">
                                <p class="text-xs font-bold text-violet-300">
                                    {{ $related->category?->name ?? $related->typeLabel() }}
                                </p>

                                <h3 class="mt-2 line-clamp-2 font-black text-white">
                                    {{ $related->title }}
                                </h3>

                                <p class="mt-3 line-clamp-2 text-sm text-gray-400">
                                    {{ $related->shortExcerpt(100) }}
                                </p>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
</section>
@endsection
