@props([
    'status' => 'pending',
])

<x-badges.status-badge
    :status="$status"
    {{ $attributes }}
/>
