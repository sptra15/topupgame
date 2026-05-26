@props([
    'tab' => '',
    'active' => false
])

<button
    onclick="switchTab('{{ $tab }}')"
    class="tab-button px-6 py-4 rounded-2xl font-semibold whitespace-nowrap transition
    {{ $active ? 'bg-violet-600 text-white' : 'hover:bg-white/5 text-gray-400' }}">

    {{ $slot }}

</button>