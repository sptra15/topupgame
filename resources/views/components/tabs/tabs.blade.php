<div class="space-y-6">

    {{-- Tabs Navigation --}}
    <div
        class="flex flex-wrap items-center gap-3 p-3 rounded-[30px] bg-slate-900 border border-white/10 overflow-x-auto">

        {{ $nav }}

    </div>

    {{-- Tabs Content --}}
    <div>

        {{ $slot }}

    </div>

</div>