@extends('layouts.superadmin')

@section('content')

<section>

    {{-- Header --}}
    <div class="mb-10">

        <h1 class="text-5xl font-black mb-4">
            Activity Logs
        </h1>

        <p class="text-gray-400 text-lg">
            Monitoring seluruh aktivitas platform dan admin.
        </p>

    </div>

    {{-- Filters --}}
    <div class="bg-slate-900 border border-white/10 rounded-[40px] p-6 mb-8">

        <div class="grid md:grid-cols-4 gap-5">

            @include('components.forms.input',[
                'label' => 'Search Logs',
                'name' => 'search',
                'placeholder' => 'Cari logs'
            ])

            @include('components.forms.select',[
                'label' => 'Log Type',
                'name' => 'type'
            ])

                <option>All Logs</option>
                <option>Activity</option>
                <option>Security</option>
                <option>API</option>
                <option>Login</option>

            @endinclude

            @include('components.forms.select',[
                'label' => 'Status',
                'name' => 'status'
            ])

                <option>Success</option>
                <option>Warning</option>
                <option>Error</option>

            @endinclude

            @include('components.forms.input',[
                'label' => 'Date',
                'name' => 'date',
                'type' => 'date'
            ])

        </div>

    </div>

    {{-- Logs --}}
    <div class="space-y-5">

        @for($i = 0; $i < 10; $i++)

        <div class="bg-slate-900 border border-white/10 rounded-[35px] p-6">

            <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-5">

                <div class="flex items-start gap-5">

                    {{-- Icon --}}
                    <div class="w-16 h-16 rounded-2xl bg-violet-500/20 flex items-center justify-center text-3xl">

                        📜

                    </div>

                    {{-- Content --}}
                    <div>

                        <div class="flex items-center gap-4 mb-3">

                            <h3 class="text-xl font-black">

                                Admin Updated Payment Settings

                            </h3>

                            @include('components.badges.status-badge',[
                                'status' => 'success'
                            ])

                        </div>

                        <p class="text-gray-400 leading-relaxed mb-3">

                            Perubahan konfigurasi payment gateway Midtrans berhasil dilakukan.

                        </p>

                        <div class="flex flex-wrap gap-5 text-sm text-gray-500">

                            <span>
                                IP: 192.168.1.2
                            </span>

                            <span>
                                Browser: Chrome
                            </span>

                            <span>
                                Device: Windows
                            </span>

                        </div>

                    </div>

                </div>

                {{-- Time --}}
                <div class="text-right">

                    <p class="text-sm text-gray-500 mb-2">
                        26 May 2026
                    </p>

                    <h4 class="font-bold">
                        14:32 PM
                    </h4>

                </div>

            </div>

        </div>

        @endfor

    </div>

</section>

@endsection