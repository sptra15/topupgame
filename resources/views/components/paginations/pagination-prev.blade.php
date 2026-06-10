@props([
    'href' => null,
    'disabled' => false,
])

<x-paginations.pagination-button
    :href="$href"
    :disabled="$disabled"
    {{ $attributes }}>

    ← Prev

</x-paginations.pagination-button>
