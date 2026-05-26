<div class="bg-slate-900 border border-white/10 rounded-[40px] overflow-hidden">

    <div class="overflow-x-auto">

        <table class="w-full">

            <thead class="bg-white/5">

                <tr>

                    <th class="px-6 py-5 text-left">
                        Product
                    </th>

                    <th class="px-6 py-5 text-left">
                        Game
                    </th>

                    <th class="px-6 py-5 text-left">
                        Price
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

                @for($i = 0; $i < 6; $i++)

                <tr class="border-t border-white/5 hover:bg-white/5 transition">

                    <td class="px-6 py-5">

                        <div class="flex items-center gap-4">

                            <img
                                src="https://images.unsplash.com/photo-1542751371-adc38448a05e"
                                class="w-14 h-14 rounded-2xl object-cover">

                            <div>

                                <h3 class="font-bold">
                                    172 Diamond
                                </h3>

                                <p class="text-sm text-gray-400">
                                    Product ID #P00{{ $i }}
                                </p>

                            </div>

                        </div>

                    </td>

                    <td class="px-6 py-5">
                        Mobile Legends
                    </td>

                    <td class="px-6 py-5 font-semibold text-violet-400">
                        Rp 50.000
                    </td>

                    <td class="px-6 py-5">

                        @include('components.badges.status-badge',[
                            'status' => 'active'
                        ])

                    </td>

                    <td class="px-6 py-5">

                        <div class="flex items-center justify-end gap-3">

                            <button
                                class="px-4 py-2 rounded-xl bg-cyan-500 hover:bg-cyan-600 text-sm">

                                Edit

                            </button>

                            <button
                                class="px-4 py-2 rounded-xl bg-red-500 hover:bg-red-600 text-sm">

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