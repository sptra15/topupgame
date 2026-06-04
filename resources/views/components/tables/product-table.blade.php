<div class="w-full max-w-full overflow-hidden">

    <div class="w-full overflow-x-auto rounded-[28px] sm:rounded-[40px] border border-white/10 bg-slate-900">

        <table class="w-full min-w-[900px]">

            <thead class="bg-white/5">

                <tr>

                    <th class="px-4 sm:px-6 py-5 text-left text-sm sm:text-base font-semibold whitespace-nowrap">
                        Product
                    </th>

                    <th class="px-4 sm:px-6 py-5 text-left text-sm sm:text-base font-semibold whitespace-nowrap">
                        Game
                    </th>

                    <th class="px-4 sm:px-6 py-5 text-left text-sm sm:text-base font-semibold whitespace-nowrap">
                        Price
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

                @for($i = 0; $i < 6; $i++)

                    <tr class="border-t border-white/5 hover:bg-white/5 transition">

                        {{-- Product --}}
                        <td class="px-4 sm:px-6 py-5 whitespace-nowrap">

                            <div class="flex items-center gap-3 sm:gap-4">

                                <img
                                    src="https://images.unsplash.com/photo-1542751371-adc38448a05e"
                                    class="w-12 h-12 sm:w-14 sm:h-14 rounded-2xl object-cover shrink-0">

                                <div>

                                    <h3 class="font-bold text-sm sm:text-base">
                                        172 Diamond
                                    </h3>

                                    <p class="text-xs sm:text-sm text-gray-400">
                                        Product ID #P00{{ $i }}
                                    </p>

                                </div>

                            </div>

                        </td>

                        {{-- Game --}}
                        <td class="px-4 sm:px-6 py-5 whitespace-nowrap text-sm sm:text-base">
                            Mobile Legends
                        </td>

                        {{-- Price --}}
                        <td class="px-4 sm:px-6 py-5 whitespace-nowrap">

                            <span class="font-semibold text-violet-400 text-sm sm:text-base">
                                Rp 50.000
                            </span>

                        </td>

                        {{-- Status --}}
                        <td class="px-4 sm:px-6 py-5 whitespace-nowrap">

                            @include('components.badges.status-badge',[
                                'status' => 'active'
                            ])

                        </td>

                        {{-- Action --}}
                        <td class="px-4 sm:px-6 py-5 whitespace-nowrap">

                            <div class="flex items-center justify-end gap-2 sm:gap-3">

                                <button
                                    class="px-3 sm:px-4 py-2 rounded-xl bg-cyan-500 hover:bg-cyan-600 text-xs sm:text-sm transition">

                                    Edit

                                </button>

                                <button
                                    class="px-3 sm:px-4 py-2 rounded-xl bg-red-500 hover:bg-red-600 text-xs sm:text-sm transition">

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