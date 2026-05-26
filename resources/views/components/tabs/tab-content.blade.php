@props([
    'id' => '',
    'active' => false
])

<div
    id="{{ $id }}"
    class="tab-content {{ $active ? '' : 'hidden' }}">

    {{ $slot }}

</div>