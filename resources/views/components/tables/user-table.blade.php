<div class="bg-slate-900 border border-white/10 rounded-[40px] overflow-hidden">

    <div class="overflow-x-auto">

        <table class="w-full">

            <thead class="bg-white/5">

                <tr>

                    <th class="px-6 py-5 text-left">
                        User
                    </th>

                    <th class="px-6 py-5 text-left">
                        Membership
                    </th>

                    <th class="px-6 py-5 text-left">
                        Transactions
                    </th>

                    <th class="px-6 py-5 text-left">
                        Status
                    </th>

                    <th class="px-6 py-5 text-right">
                        Action
                    </th>

                </tr>

            </thead>

            <tbody>

                @for($i = 0; $i < 8; $i++)

                <tr class="border-t border-white/5 hover:bg-white/5 transition">

                    {{-- User --}}
                    <td class="px-6 py-5">

                        <div class="flex items-center gap-4">

                            <img
                                src="https://i.pravatar.cc/200?img={{ $i + 10 }}"
                                class="w-14 h-14 rounded-2xl object-cover">

                            <div>

                                <h3 class="font-bold">
                                    User Gaming {{ $i + 1 }}
                                </h3>

                                <p class="text-sm text-gray-400">
                                    user{{ $i + 1 }}@gmail.com
                                </p>

                            </div>

                        </div>

                    </td>

                    {{-- Membership --}}
                    <td class="px-6 py-5">

                        @php
                            $memberships = ['bronze','gold','platinum'];
                            $membership = $memberships[array_rand($memberships)];
                        @endphp

                        @include('components.badges.membership-badge',[
                            'level' => $membership
                        ])

                    </td>

                    {{-- Transactions --}}
                    <td class="px-6 py-5 font-semibold">
                        {{ rand(10,300) }} Transactions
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

                                Detail

                            </button>

                            <button
                                class="px-4 py-2 rounded-xl bg-yellow-500 hover:bg-yellow-600">

                                Suspend

                            </button>

                            <button
                                class="px-4 py-2 rounded-xl bg-red-500 hover:bg-red-600">

                                Ban

                            </button>

                        </div>

                    </td>

                </tr>

                @endfor

            </tbody>

        </table>

    </div>

</div>