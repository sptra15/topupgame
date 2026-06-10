@props([
    'status' => 'pending',
    'label' => null,
])

@php
    $normalizedStatus =
        strtolower(
            trim(
                (string) $status
            )
        );

    $colors = [
        /*
        |--------------------------------------------------------------------------
        | General
        |--------------------------------------------------------------------------
        */

        'active' =>
            'border-green-500/20 bg-green-500/10 text-green-300',

        'available' =>
            'border-cyan-500/20 bg-cyan-500/10 text-cyan-300',

        'inactive' =>
            'border-gray-500/20 bg-gray-500/10 text-gray-400',

        'disabled' =>
            'border-gray-500/20 bg-gray-500/10 text-gray-400',

        /*
        |--------------------------------------------------------------------------
        | Transactions
        |--------------------------------------------------------------------------
        */

        'success' =>
            'border-green-500/20 bg-green-500/10 text-green-300',

        'paid' =>
            'border-green-500/20 bg-green-500/10 text-green-300',

        'pending' =>
            'border-yellow-500/20 bg-yellow-500/10 text-yellow-300',

        'processing' =>
            'border-blue-500/20 bg-blue-500/10 text-blue-300',

        'failed' =>
            'border-red-500/20 bg-red-500/10 text-red-300',

        'expired' =>
            'border-orange-500/20 bg-orange-500/10 text-orange-300',

        'cancelled' =>
            'border-gray-500/20 bg-gray-500/10 text-gray-400',

        'refunded' =>
            'border-cyan-500/20 bg-cyan-500/10 text-cyan-300',

        'unpaid' =>
            'border-yellow-500/20 bg-yellow-500/10 text-yellow-300',

        /*
        |--------------------------------------------------------------------------
        | Approval
        |--------------------------------------------------------------------------
        */

        'approved' =>
            'border-green-500/20 bg-green-500/10 text-green-300',

        'rejected' =>
            'border-red-500/20 bg-red-500/10 text-red-300',

        /*
        |--------------------------------------------------------------------------
        | Content
        |--------------------------------------------------------------------------
        */

        'published' =>
            'border-green-500/20 bg-green-500/10 text-green-300',

        'draft' =>
            'border-yellow-500/20 bg-yellow-500/10 text-yellow-300',

        /*
        |--------------------------------------------------------------------------
        | Security
        |--------------------------------------------------------------------------
        */

        'verified' =>
            'border-green-500/20 bg-green-500/10 text-green-300',

        'protected' =>
            'border-green-500/20 bg-green-500/10 text-green-300',

        'suspicious' =>
            'border-yellow-500/20 bg-yellow-500/10 text-yellow-300',

        'blocked' =>
            'border-red-500/20 bg-red-500/10 text-red-300',

        'banned' =>
            'border-red-500/20 bg-red-500/10 text-red-300',

        'suspended' =>
            'border-yellow-500/20 bg-yellow-500/10 text-yellow-300',

        'invalid' =>
            'border-red-500/20 bg-red-500/10 text-red-300',

        /*
        |--------------------------------------------------------------------------
        | System
        |--------------------------------------------------------------------------
        */

        'completed' =>
            'border-green-500/20 bg-green-500/10 text-green-300',

        'scheduled' =>
            'border-blue-500/20 bg-blue-500/10 text-blue-300',

        'restoring' =>
            'border-violet-500/20 bg-violet-500/10 text-violet-300',

        'info' =>
            'border-blue-500/20 bg-blue-500/10 text-blue-300',

        'warning' =>
            'border-yellow-500/20 bg-yellow-500/10 text-yellow-300',

        'error' =>
            'border-red-500/20 bg-red-500/10 text-red-300',

        'critical' =>
            'border-red-500/30 bg-red-700/20 text-red-200',
    ];

    $labels = [
        'active' =>
            'Active',

        'available' =>
            'Available',

        'inactive' =>
            'Inactive',

        'disabled' =>
            'Disabled',

        'success' =>
            'Success',

        'paid' =>
            'Paid',

        'pending' =>
            'Pending',

        'processing' =>
            'Processing',

        'failed' =>
            'Failed',

        'expired' =>
            'Expired',

        'cancelled' =>
            'Cancelled',

        'refunded' =>
            'Refunded',

        'unpaid' =>
            'Unpaid',

        'approved' =>
            'Approved',

        'rejected' =>
            'Rejected',

        'published' =>
            'Published',

        'draft' =>
            'Draft',

        'verified' =>
            'Verified',

        'protected' =>
            'Protected',

        'suspicious' =>
            'Suspicious',

        'blocked' =>
            'Blocked',

        'banned' =>
            'Banned',

        'suspended' =>
            'Suspended',

        'invalid' =>
            'Invalid',

        'completed' =>
            'Completed',

        'scheduled' =>
            'Scheduled',

        'restoring' =>
            'Restoring',

        'info' =>
            'Info',

        'warning' =>
            'Warning',

        'error' =>
            'Error',

        'critical' =>
            'Critical',
    ];

    $badgeClass =
        $colors[$normalizedStatus]
        ?? 'border-gray-500/20 bg-gray-500/10 text-gray-400';

    $statusLabel =
        $label
        ?? (
            $labels[$normalizedStatus]
            ?? ucwords(
                str_replace(
                    [
                        '-',
                        '_',
                    ],
                    ' ',
                    $normalizedStatus
                )
            )
        );
@endphp

<span
    {{ $attributes->merge([
        'class' =>
            "inline-flex items-center whitespace-nowrap rounded-full border px-3 py-1.5 text-[11px] font-black {$badgeClass}",
    ]) }}>

    {{ $statusLabel }}

</span>
