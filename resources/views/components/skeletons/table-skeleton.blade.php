@props([
    'rows' => 6,
    'columns' => 5
])

<div class="w-full max-w-full overflow-hidden">

    <div class="w-full overflow-x-auto rounded-[28px] border border-white/10 bg-slate-900">

        <table class="w-full min-w-[900px]">

            <thead class="bg-white/5">

                <tr>

                    @for($i = 0; $i < $columns; $i++)

                        <th class="px-6 py-5">

                            <div class="h-4 w-28 rounded-full bg-white/10 animate-pulse"></div>

                        </th>

                    @endfor

                </tr>

            </thead>

            <tbody>

                @for($row = 0; $row < $rows; $row++)

                    <tr class="border-t border-white/5">

                        @for($col = 0; $col < $columns; $col++)

                            <td class="px-6 py-5">

                                <div class="h-5 w-full max-w-[180px] rounded-full bg-white/10 animate-pulse"></div>

                            </td>

                        @endfor

                    </tr>

                @endfor

            </tbody>

        </table>

    </div>

</div>