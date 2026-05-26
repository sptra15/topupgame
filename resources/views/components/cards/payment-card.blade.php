<label class="block">

    <input
        type="radio"
        name="payment_method"
        value="{{ $value }}"
        class="hidden peer">

    <div class="border border-white/10 bg-slate-900 rounded-2xl p-5 cursor-pointer peer-checked:border-violet-500 peer-checked:bg-violet-500/10 transition">

        <div class="flex items-center justify-between">

            <div class="flex items-center gap-4">

                <img
                    src="{{ $image }}"
                    class="w-14 h-14 object-contain">

                <div>

                    <h3 class="font-semibold">
                        {{ $title }}
                    </h3>

                    <p class="text-sm text-gray-400">
                        {{ $description }}
                    </p>

                </div>

            </div>

            <div class="w-5 h-5 rounded-full border-2 border-violet-500 peer-checked:bg-violet-500"></div>

        </div>

    </div>

</label>