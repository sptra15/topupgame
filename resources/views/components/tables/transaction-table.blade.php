<div class="w-full max-w-full overflow-hidden">

    <div class="w-full overflow-x-auto rounded-[28px] sm:rounded-[40px] border border-white/10 bg-slate-900">

        <table class="w-full min-w-[850px]">

            <thead class="bg-white/5">

                <tr>

                    <th class="px-4 sm:px-6 py-5 text-left text-sm sm:text-base font-semibold whitespace-nowrap">
                        Invoice
                    </th>

                    <th class="px-4 sm:px-6 py-5 text-left text-sm sm:text-base font-semibold whitespace-nowrap">
                        Product
                    </th>

                    <th class="px-4 sm:px-6 py-5 text-left text-sm sm:text-base font-semibold whitespace-nowrap">
                        Payment
                    </th>

                    <th class="px-4 sm:px-6 py-5 text-left text-sm sm:text-base font-semibold whitespace-nowrap">
                        Total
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

                @forelse($transactions as $transaction)

                    <tr class="border-t border-white/5 hover:bg-white/5 transition">

                        {{-- Invoice --}}
                        <td class="px-4 sm:px-6 py-5 whitespace-nowrap">

                            <div>

                                <h4 class="font-bold text-sm sm:text-base">
                                    {{ $transaction->invoice }}
                                </h4>

                                <p class="text-xs sm:text-sm text-gray-400">
                                    26 Mei 2026
                                </p>

                            </div>

                        </td>

                        {{-- Product --}}
                        <td class="px-4 sm:px-6 py-5 whitespace-nowrap">

                            <div class="flex items-center gap-3 sm:gap-4">

                                <div class="w-10 h-10 sm:w-12 sm:h-12 rounded-2xl bg-violet-500/20 flex items-center justify-center text-xl sm:text-2xl shrink-0">
                                    🎮
                                </div>

                                <div>

                                    <h4 class="font-semibold text-sm sm:text-base">
                                        {{ $transaction->product }}
                                    </h4>

                                    <p class="text-xs sm:text-sm text-gray-400">
                                        Top Up Game
                                    </p>

                                </div>

                            </div>

                        </td>

                        {{-- Payment --}}
                        <td class="px-4 sm:px-6 py-5 whitespace-nowrap">

                            <span class="inline-flex px-3 sm:px-4 py-2 rounded-xl bg-cyan-500/10 text-cyan-400 text-xs sm:text-sm font-semibold">
                                {{ $transaction->payment }}
                            </span>

                        </td>

                        {{-- Total --}}
                        <td class="px-4 sm:px-6 py-5 whitespace-nowrap">

                            <span class="font-bold text-violet-400 text-sm sm:text-base">
                                Rp {{ number_format($transaction->total, 0, ',', '.') }}
                            </span>

                        </td>

                        {{-- Status --}}
                        <td class="px-4 sm:px-6 py-5 whitespace-nowrap">

                            @include('components.badges.status-badge',[
                                'status' => $transaction->status
                            ])

                        </td>

                        {{-- Action --}}
                        <td class="px-4 sm:px-6 py-5 whitespace-nowrap">

                            <div class="flex justify-end gap-2 sm:gap-3">

                                <button class="px-3 sm:px-4 py-2 rounded-xl bg-violet-600 hover:bg-violet-700 transition text-xs sm:text-sm">
                                    Detail
                                </button>

                                <button class="px-3 sm:px-4 py-2 rounded-xl bg-white/5 hover:bg-white/10 transition text-xs sm:text-sm">
                                    Invoice
                                </button>

                            </div>

                        </td>

                    </tr>

                @empty

                    <tr>

                        <td colspan="6" class="px-6 py-16 text-center">

                            <div class="flex flex-col items-center">

                                <div class="w-20 h-20 rounded-full bg-violet-500/20 flex items-center justify-center text-4xl mb-6">
                                    📭
                                </div>

                                <h3 class="text-2xl font-black mb-3">
                                    Belum Ada Transaksi
                                </h3>

                                <p class="text-gray-400">
                                    Data transaksi belum tersedia.
                                </p>

                            </div>

                        </td>

                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>