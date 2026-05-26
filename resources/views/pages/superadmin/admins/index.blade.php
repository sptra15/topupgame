@extends('layouts.superadmin')

@section('content')

<section>

    {{-- Header --}}
    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-5 mb-10">

        <div>

            <h1 class="text-5xl font-black mb-4">
                Admin Management
            </h1>

            <p class="text-gray-400 text-lg">
                Kelola seluruh admin platform.
            </p>

        </div>

        <button
            class="px-6 py-4 rounded-2xl bg-violet-600 hover:bg-violet-700">

            + Create Admin

        </button>

    </div>

    {{-- Admin Table --}}
    <div class="bg-slate-900 border border-white/10 rounded-[40px] overflow-hidden">

        <div class="overflow-x-auto">

            <table class="w-full">

                <thead class="bg-white/5">

                    <tr>

                        <th class="px-6 py-5 text-left">
                            Admin
                        </th>

                        <th class="px-6 py-5 text-left">
                            Role
                        </th>

                        <th class="px-6 py-5 text-left">
                            Permissions
                        </th>

                        <th class="px-6 py-5 text-left">
                            Status
                        </th>

                        <th class="px-6 py-5 text-right">
                            Actions
                        </th>

                    </tr>

                </thead>

                <tbody>

                    @for($i = 0; $i < 6; $i++)

                    <tr class="border-t border-white/5 hover:bg-white/5">

                        {{-- User --}}
                        <td class="px-6 py-5">

                            <div class="flex items-center gap-4">

                                <img
                                    src="https://i.pravatar.cc/200?img={{ $i + 20 }}"
                                    class="w-14 h-14 rounded-2xl">

                                <div>

                                    <h3 class="font-bold">
                                        Admin {{ $i + 1 }}
                                    </h3>

                                    <p class="text-sm text-gray-400">
                                        admin{{ $i + 1 }}@mail.com
                                    </p>

                                </div>

                            </div>

                        </td>

                        {{-- Role --}}
                        <td class="px-6 py-5">

                            <span class="px-4 py-2 rounded-full bg-violet-500/20 text-violet-400">

                                Super Admin

                            </span>

                        </td>

                        {{-- Permissions --}}
                        <td class="px-6 py-5">

                            Full Access

                        </td>

                        {{-- Status --}}
                        <td class="px-6 py-5">

                            @include('components.badges.status-badge',[
                                'status' => 'active'
                            ])

                        </td>

                        {{-- Actions --}}
                        <td class="px-6 py-5">

                            <div class="flex justify-end gap-3">

                                <button
                                    class="px-4 py-2 rounded-xl bg-cyan-500 hover:bg-cyan-600">

                                    Edit

                                </button>

                                <button
                                    class="px-4 py-2 rounded-xl bg-yellow-500 hover:bg-yellow-600">

                                    Suspend

                                </button>

                                <button
                                    class="px-4 py-2 rounded-xl bg-red-500 hover:bg-red-600">

                                    Delete

                                </button>

                            </div>

                        </td>

                    </tr>

                    @endfor

                </tbody>

            </table>

        </div>

    </div>

</section>

@endsection