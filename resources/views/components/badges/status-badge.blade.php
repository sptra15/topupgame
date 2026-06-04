@props([
    'status' => 'pending'
])

@php
    $status = strtolower(trim($status));

    $colors = [
        'active' => 'border-green-500/20 bg-green-500/20 text-green-400',
        'available' => 'border-cyan-500/20 bg-cyan-500/20 text-cyan-400',
        'inactive' => 'border-gray-500/20 bg-gray-500/20 text-gray-400',

        'success' => 'border-green-500/20 bg-green-500/20 text-green-400',
        'pending' => 'border-yellow-500/20 bg-yellow-500/20 text-yellow-400',
        'processing' => 'border-blue-500/20 bg-blue-500/20 text-blue-400',
        'failed' => 'border-red-500/20 bg-red-500/20 text-red-400',

        'published' => 'border-green-500/20 bg-green-500/20 text-green-400',
        'draft' => 'border-yellow-500/20 bg-yellow-500/20 text-yellow-400',
        'expired' => 'border-gray-500/20 bg-gray-500/20 text-gray-400',

        'banned' => 'border-red-500/20 bg-red-500/20 text-red-400',
        'suspended' => 'border-yellow-500/20 bg-yellow-500/20 text-yellow-400',

        'info' => 'border-blue-500/20 bg-blue-500/20 text-blue-400',
        'warning' => 'border-yellow-500/20 bg-yellow-500/20 text-yellow-400',
        'error' => 'border-red-500/20 bg-red-500/20 text-red-400',
        'critical' => 'border-red-500/30 bg-red-700/30 text-red-300',

        'protected' => 'border-green-500/20 bg-green-500/20 text-green-400',
        'suspicious' => 'border-yellow-500/20 bg-yellow-500/20 text-yellow-400',
        'blocked' => 'border-red-500/20 bg-red-500/20 text-red-400',
        'revoked' => 'border-gray-500/20 bg-gray-500/20 text-gray-400',

        'completed' => 'border-green-500/20 bg-green-500/20 text-green-400',
        'restoring' => 'border-violet-500/20 bg-violet-500/20 text-violet-400',
        'scheduled' => 'border-blue-500/20 bg-blue-500/20 text-blue-400',

        'expiring' => 'border-yellow-500/20 bg-yellow-500/20 text-yellow-400',
        'verified' => 'border-green-500/20 bg-green-500/20 text-green-400',
        'invalid' => 'border-red-500/20 bg-red-500/20 text-red-400',

        'paid' => 'border-green-500/20 bg-green-500/20 text-green-400',
        'unpaid' => 'border-yellow-500/20 bg-yellow-500/20 text-yellow-400',
        'refunded' => 'border-cyan-500/20 bg-cyan-500/20 text-cyan-400',
        'cancelled' => 'border-gray-500/20 bg-gray-500/20 text-gray-400',
    ];

    $labels = [
        'active' => 'Active',
        'available' => 'Available',
        'inactive' => 'Inactive',

        'success' => 'Success',
        'pending' => 'Pending',
        'processing' => 'Processing',
        'failed' => 'Failed',

        'published' => 'Published',
        'draft' => 'Draft',
        'expired' => 'Expired',

        'banned' => 'Banned',
        'suspended' => 'Suspended',

        'info' => 'Info',
        'warning' => 'Warning',
        'error' => 'Error',
        'critical' => 'Critical',

        'protected' => 'Protected',
        'suspicious' => 'Suspicious',
        'blocked' => 'Blocked',
        'revoked' => 'Revoked',

        'completed' => 'Completed',
        'restoring' => 'Restoring',
        'scheduled' => 'Scheduled',

        'expiring' => 'Expiring Soon',
        'verified' => 'Verified',
        'invalid' => 'Invalid',

        'paid' => 'Paid',
        'unpaid' => 'Unpaid',
        'refunded' => 'Refunded',
        'cancelled' => 'Cancelled',
    ];

    $badgeClass = $colors[$status]
        ?? 'border-gray-500/20 bg-gray-500/20 text-gray-400';

    $label = $labels[$status]
        ?? ucwords(str_replace(['-', '_'], ' ', $status));
@endphp

<span
    {{ $attributes->merge([
        'class' => "inline-flex items-center whitespace-nowrap rounded-full border px-4 py-2 text-xs font-bold {$badgeClass}"
    ]) }}>

    {{ $label }}

</span>