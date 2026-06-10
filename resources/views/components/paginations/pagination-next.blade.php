@props([
    'href' => null,
    'disabled' => false,
])

<x-paginations.pagination-button
    :href="$href"
    :disabled="$disabled"
    {{ $attributes }}>

    Next →

</x-paginations.pagination-button>
