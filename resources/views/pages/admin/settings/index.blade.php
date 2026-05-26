@extends('layouts.admin')

@section('content')

<section>

    {{-- Header --}}
    <div class="mb-10">

        <h1 class="text-5xl font-black mb-4">
            Website Settings
        </h1>

        <p class="text-gray-400 text-lg">
            Pengaturan utama website top up game.
        </p>

    </div>

    <div class="grid xl:grid-cols-3 gap-8">

        {{-- Sidebar --}}
        <div class="bg-slate-900 border border-white/10 rounded-[40px] p-6 h-fit">

            <div class="space-y-3">

                <button
                    class="w-full text-left px-5 py-4 rounded-2xl bg-violet-600">

                    General Settings

                </button>

                <button
                    class="w-full text-left px-5 py-4 rounded-2xl hover:bg-white/5">

                    Payment Settings

                </button>

                <button
                    class="w-full text-left px-5 py-4 rounded-2xl hover:bg-white/5">

                    API Settings

                </button>

                <button
                    class="w-full text-left px-5 py-4 rounded-2xl hover:bg-white/5">

                    SMTP Settings

                </button>

                <button
                    class="w-full text-left px-5 py-4 rounded-2xl hover:bg-white/5">

                    SEO Settings

                </button>

            </div>

        </div>

        {{-- Form --}}
        <div class="xl:col-span-2 bg-slate-900 border border-white/10 rounded-[40px] p-10">

            <h2 class="text-3xl font-black mb-10">
                General Settings
            </h2>

            <form class="space-y-6">

                @include('components.forms.input',[
                    'label' => 'Website Name',
                    'name' => 'site_name',
                    'placeholder' => 'TopupGame'
                ])

                @include('components.forms.input',[
                    'label' => 'Website URL',
                    'name' => 'site_url',
                    'placeholder' => 'https://topupgame.com'
                ])

                @include('components.forms.textarea',[
                    'label' => 'Website Description',
                    'name' => 'description',
                    'placeholder' => 'Deskripsi website'
                ])

                @include('components.forms.input',[
                    'label' => 'Email Support',
                    'name' => 'support_email',
                    'placeholder' => 'support@email.com'
                ])

                {{-- Upload Logo --}}
                <div>

                    <label class="block mb-3 font-semibold">
                        Website Logo
                    </label>

                    <div class="border-2 border-dashed border-white/10 rounded-3xl p-10 text-center">

                        <div class="text-5xl mb-5">
                            🖼️
                        </div>

                        <button
                            type="button"
                            class="px-6 py-3 rounded-2xl bg-violet-600 hover:bg-violet-700">

                            Upload Logo

                        </button>

                    </div>

                </div>

                {{-- Maintenance --}}
                <div class="flex items-center justify-between p-6 rounded-3xl bg-white/5">

                    <div>

                        <h3 class="text-xl font-bold mb-2">
                            Maintenance Mode
                        </h3>

                        <p class="text-gray-400">
                            Aktifkan mode maintenance website.
                        </p>

                    </div>

                    <label class="relative inline-flex items-center cursor-pointer">

                        <input
                            type="checkbox"
                            class="sr-only peer">

                        <div class="w-14 h-8 bg-gray-700 rounded-full peer peer-checked:bg-violet-600"></div>

                    </label>

                </div>

                {{-- Submit --}}
                <button
                    class="px-8 py-4 rounded-2xl bg-violet-600 hover:bg-violet-700 font-semibold">

                    Save Settings

                </button>

            </form>

        </div>

    </div>

</section>

@endsection