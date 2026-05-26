@extends('layouts.superadmin')

@section('content')

<section>

    {{-- Header --}}
    <div class="mb-10">

        <h1 class="text-5xl font-black mb-4">
            Security Center
        </h1>

        <p class="text-gray-400 text-lg">
            Firewall, anti spam, dan proteksi platform.
        </p>

    </div>

    <div class="grid xl:grid-cols-3 gap-8">

        {{-- Security Menu --}}
        <div class="bg-slate-900 border border-white/10 rounded-[40px] p-6 h-fit">

            <div class="space-y-3">

                <button
                    class="w-full text-left px-5 py-4 rounded-2xl bg-violet-600">

                    Firewall Settings

                </button>

                <button
                    class="w-full text-left px-5 py-4 rounded-2xl hover:bg-white/5">

                    IP Blocking

                </button>

                <button
                    class="w-full text-left px-5 py-4 rounded-2xl hover:bg-white/5">

                    Anti Spam

                </button>

                <button
                    class="w-full text-left px-5 py-4 rounded-2xl hover:bg-white/5">

                    Login Protection

                </button>

                <button
                    class="w-full text-left px-5 py-4 rounded-2xl hover:bg-white/5">

                    API Protection

                </button>

            </div>

        </div>

        {{-- Security Content --}}
        <div class="xl:col-span-2 bg-slate-900 border border-white/10 rounded-[40px] p-10">

            <h2 class="text-3xl font-black mb-10">
                Firewall Settings
            </h2>

            <div class="space-y-8">

                {{-- Firewall --}}
                <div class="flex items-center justify-between p-6 rounded-3xl bg-white/5">

                    <div>

                        <h3 class="text-xl font-bold mb-2">
                            Enable Firewall
                        </h3>

                        <p class="text-gray-400">
                            Aktifkan proteksi firewall platform.
                        </p>

                    </div>

                    <label class="relative inline-flex items-center cursor-pointer">

                        <input
                            type="checkbox"
                            checked
                            class="sr-only peer">

                        <div class="w-14 h-8 bg-gray-700 rounded-full peer peer-checked:bg-violet-600"></div>

                    </label>

                </div>

                {{-- Anti Brute Force --}}
                <div class="flex items-center justify-between p-6 rounded-3xl bg-white/5">

                    <div>

                        <h3 class="text-xl font-bold mb-2">
                            Anti Brute Force
                        </h3>

                        <p class="text-gray-400">
                            Proteksi login brute force attack.
                        </p>

                    </div>

                    <label class="relative inline-flex items-center cursor-pointer">

                        <input
                            type="checkbox"
                            checked
                            class="sr-only peer">

                        <div class="w-14 h-8 bg-gray-700 rounded-full peer peer-checked:bg-violet-600"></div>

                    </label>

                </div>

                {{-- Auto Block IP --}}
                <div class="flex items-center justify-between p-6 rounded-3xl bg-white/5">

                    <div>

                        <h3 class="text-xl font-bold mb-2">
                            Auto Block Suspicious IP
                        </h3>

                        <p class="text-gray-400">
                            Otomatis blokir IP mencurigakan.
                        </p>

                    </div>

                    <label class="relative inline-flex items-center cursor-pointer">

                        <input
                            type="checkbox"
                            checked
                            class="sr-only peer">

                        <div class="w-14 h-8 bg-gray-700 rounded-full peer peer-checked:bg-violet-600"></div>

                    </label>

                </div>

                {{-- Rate Limit --}}
                <div>

                    <label class="block mb-3 font-semibold">
                        API Rate Limit
                    </label>

                    <input
                        type="text"
                        value="1000 Request / Minute"
                        class="w-full rounded-2xl bg-white/5 border border-white/10 px-5 py-4">

                </div>

                {{-- Save --}}
                <button
                    class="px-8 py-4 rounded-2xl bg-violet-600 hover:bg-violet-700">

                    Save Security Settings

                </button>

            </div>

        </div>

    </div>

</section>

@endsection