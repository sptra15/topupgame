@extends('layouts.admin')

@section('content')

<section>

    {{-- Header --}}
    <div class="mb-10">

        <h1 class="text-5xl font-black mb-4">
            CMS Management
        </h1>

        <p class="text-gray-400 text-lg">
            Atur tampilan frontend website tanpa coding.
        </p>

    </div>

    {{-- CMS Grid --}}
    <div class="grid md:grid-cols-2 xl:grid-cols-3 gap-8">

        {{-- Hero Section --}}
        <div class="bg-slate-900 border border-white/10 rounded-[40px] p-8">

            <div class="w-16 h-16 rounded-2xl bg-violet-500/20 flex items-center justify-center text-3xl mb-6">
                🏠
            </div>

            <h2 class="text-3xl font-black mb-4">
                Hero Section
            </h2>

            <p class="text-gray-400 mb-8">
                Edit banner utama homepage.
            </p>

            <button
                class="w-full py-4 rounded-2xl bg-violet-600 hover:bg-violet-700">

                Edit Hero

            </button>

        </div>

        {{-- Banner --}}
        <div class="bg-slate-900 border border-white/10 rounded-[40px] p-8">

            <div class="w-16 h-16 rounded-2xl bg-cyan-500/20 flex items-center justify-center text-3xl mb-6">
                🎨
            </div>

            <h2 class="text-3xl font-black mb-4">
                Banner Website
            </h2>

            <p class="text-gray-400 mb-8">
                Kelola banner promosi homepage.
            </p>

            <button
                class="w-full py-4 rounded-2xl bg-cyan-500 hover:bg-cyan-600">

                Manage Banner

            </button>

        </div>

        {{-- SEO --}}
        <div class="bg-slate-900 border border-white/10 rounded-[40px] p-8">

            <div class="w-16 h-16 rounded-2xl bg-green-500/20 flex items-center justify-center text-3xl mb-6">
                🔍
            </div>

            <h2 class="text-3xl font-black mb-4">
                SEO Settings
            </h2>

            <p class="text-gray-400 mb-8">
                Atur title, meta description, dan keyword.
            </p>

            <button
                class="w-full py-4 rounded-2xl bg-green-500 hover:bg-green-600">

                SEO Settings

            </button>

        </div>

    </div>

</section>

@endsection