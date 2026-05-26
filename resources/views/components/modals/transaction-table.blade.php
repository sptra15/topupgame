<div class="overflow-x-auto rounded-3xl border border-white/10">

    <table class="w-full">

        <thead class="bg-slate-900">

            <tr>

                <th class="text-left px-6 py-5 text-sm font-semibold">
                    Invoice
                </th>

                <th class="text-left px-6 py-5 text-sm font-semibold">
                    Product
                </th>

                <th class="text-left px-6 py-5 text-sm font-semibold">
                    Payment
                </th>

                <th class="text-left px-6 py-5 text-sm font-semibold">
                    Total
                </th>

                <th class="text-left px-6 py-5 text-sm font-semibold">
                    Status
                </th>

                <th class="text-left px-6 py-5 text-sm font-semibold">
                    Action
                </th>

            </tr>

        </thead>

        <tbody>

            @foreach($transactions as $transaction)

            <tr class="border-t border-white/10">

                <td class="px-6 py-5">
                    {{ $transaction->invoice }}
                </td>

                <td class="px-6 py-5">
                    {{ $transaction->product }}
                </td>

                <td class="px-6 py-5">
                    {{ $transaction->payment }}
                </td>

                <td class="px-6 py-5">
                    Rp {{ number_format($transaction->total) }}
                </td>

                <td class="px-6 py-5">

                    @include('components.badges.status-badge',[
                        'status' => $transaction->status
                    ])

                </td>

                <td class="px-6 py-5">

                    <button
                        class="px-4 py-2 rounded-xl bg-violet-600 hover:bg-violet-700">

                        Detail

                    </button>

                </td>

            </tr>

            @endforeach

        </tbody>

    </table>

</div>