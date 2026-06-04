<div class="w-full max-w-full overflow-hidden">

    <div class="w-full overflow-x-auto rounded-[28px] sm:rounded-[40px] border border-white/10 bg-slate-900">

        <table class="w-full min-w-[950px]">

            <thead class="bg-white/5">

                <tr>

                    <th class="px-4 sm:px-6 py-5 text-left text-sm sm:text-base font-semibold whitespace-nowrap">
                        User
                    </th>

                    <th class="px-4 sm:px-6 py-5 text-left text-sm sm:text-base font-semibold whitespace-nowrap">
                        Membership
                    </th>

                    <th class="px-4 sm:px-6 py-5 text-left text-sm sm:text-base font-semibold whitespace-nowrap">
                        Transactions
                    </th>

                    <th class="px-4 sm:px-6 py-5 text-left text-sm sm:text-base font-semibold whitespace-nowrap">
                        Status
                    </th>

                    <th class="px-4 sm:px-6 py-5 text-right text-sm sm:text-base font-semibold whitespace-nowrap">
                        Action
                    </th>

                </tr>

            </thead>

            <tbody>

                @for($i = 0; $i < 8; $i++)

                    <tr class="border-t border-white/5 hover:bg-white/5 transition">

                        {{-- User --}}
                        <td class="px-4 sm:px-6 py-5 whitespace-nowrap">

                            <div class="flex items-center gap-3 sm:gap-4">

                                <img
                                    src="https://i.pravatar.cc/200?img={{ $i + 10 }}"
                                    class="w-12 h-12 sm:w-14 sm:h-14 rounded-2xl object-cover shrink-0">

                                <div>

                                    <h3 class="font-bold text-sm sm:text-base">
                                        User Gaming {{ $i + 1 }}
                                    </h3>

                                    <p class="text-xs sm:text-sm text-gray-400">
                                        user{{ $i + 1 }}@gmail.com
                                    </p>

                                </div>

                            </div>

                        </td>

                        {{-- Membership --}}
                        <td class="px-4 sm:px-6 py-5 whitespace-nowrap">

                            @php
                                $memberships = ['bronze','gold','platinum'];
                                $membership = $memberships[array_rand($memberships)];
                            @endphp

                            @include('components.badges.membership-badge',[
                                'level' => $membership
                            ])

                        </td>

                        {{-- Transactions --}}
                        <td class="px-4 sm:px-6 py-5 whitespace-nowrap">

                            <span class="font-semibold text-sm sm:text-base">
                                {{ rand(10,300) }} Transactions
                            </span>

                        </td>

                        {{-- Status --}}
                        <td class="px-4 sm:px-6 py-5 whitespace-nowrap">

                            @include('components.badges.status-badge',[
                                'status' => 'active'
                            ])

                        </td>

                        {{-- Actions --}}
                        <td class="px-4 sm:px-6 py-5 whitespace-nowrap">

                            <div class="flex justify-end gap-2 sm:gap-3">

                                <button
                                    class="px-3 sm:px-4 py-2 rounded-xl bg-cyan-500 hover:bg-cyan-600 text-xs sm:text-sm transition">

                                    Detail

                                </button>

                                <button
                                    class="px-3 sm:px-4 py-2 rounded-xl bg-yellow-500 hover:bg-yellow-600 text-xs sm:text-sm transition">

                                    Suspend

                                </button>

                                <button
                                    class="px-3 sm:px-4 py-2 rounded-xl bg-red-500 hover:bg-red-600 text-xs sm:text-sm transition">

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