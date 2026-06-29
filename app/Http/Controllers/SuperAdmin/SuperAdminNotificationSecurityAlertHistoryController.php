<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\SuperAdminNotificationSecurityAlertState;
use App\Models\User;
use App\Services\SuperAdminSidebarBadgeService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Throwable;

class SuperAdminNotificationSecurityAlertHistoryController extends Controller
{
    /**
     * Halaman riwayat Security Alert yang sudah resolved.
     */
    public function index(Request $request): View
    {
        $filters =
            $this->filters(
                request:
                    $request
            );

        $query =
            $this->buildQuery(
                filters:
                    $filters
            );

        return view(
            'pages.superadmin.notification-center.security-alert-history',
            [
                'title' =>
                    'Resolved Security Alert History - IBAYSTORE',

                'alerts' =>
                    (clone $query)
                        ->latest(
                            'resolved_at'
                        )
                        ->paginate(
                            20
                        )
                        ->withQueryString(),

                'stats' =>
                    $this->stats(),

                'filters' =>
                    $filters,

                'severityOptions' =>
                    $this->severityOptions(),

                'users' =>
                    $this->users(),
            ]
        );
    }

    /**
     * Export CSV riwayat resolved security alert.
     */
    public function exportCsv(Request $request): StreamedResponse
    {
        $filters =
            $this->filters(
                request:
                    $request
            );

        $query =
            $this->buildQuery(
                filters:
                    $filters
            );

        $fileName =
            'resolved-security-alert-history-'
            .now()
                ->timezone(
                    'Asia/Jakarta'
                )
                ->format(
                    'Ymd-His'
                )
            .'.csv';

        return response()
            ->streamDownload(
                function () use ($query): void {
                    $handle =
                        fopen(
                            'php://output',
                            'w'
                        );

                    if ($handle === false) {
                        return;
                    }

                    fwrite(
                        $handle,
                        "\xEF\xBB\xBF"
                    );

                    fputcsv(
                        $handle,
                        [
                            'ID',
                            'Alert ID',
                            'Alert Title',
                            'Alert Severity',
                            'Resolved By',
                            'Resolver Email',
                            'Admin Note',
                            'Resolved IP',
                            'Resolved User Agent',
                            'Resolved At',
                            'Created At',
                            'Metadata JSON',
                        ]
                    );

                    (clone $query)
                        ->latest(
                            'resolved_at'
                        )
                        ->chunkById(
                            250,
                            function ($alerts) use ($handle): void {
                                foreach ($alerts as $alert) {
                                    /** @var SuperAdminNotificationSecurityAlertState $alert */

                                    $metadata =
                                        $alert->metadata_json
                                        ?: [];

                                    fputcsv(
                                        $handle,
                                        [
                                            $alert->id,

                                            $alert->alert_id,

                                            data_get(
                                                $metadata,
                                                'alert_title',
                                                '-'
                                            ),

                                            data_get(
                                                $metadata,
                                                'alert_severity',
                                                '-'
                                            ),

                                            $alert->resolver?->name
                                            ?: '-',

                                            $alert->resolver?->email
                                            ?: '-',

                                            $alert->admin_note
                                            ?: '-',

                                            data_get(
                                                $metadata,
                                                'resolved_ip',
                                                '-'
                                            ),

                                            data_get(
                                                $metadata,
                                                'resolved_user_agent',
                                                '-'
                                            ),

                                            $this->dateTimeLabel(
                                                value:
                                                    $alert->resolved_at
                                            ),

                                            $this->dateTimeLabel(
                                                value:
                                                    $alert->created_at
                                            ),

                                            json_encode(
                                                $metadata,
                                                JSON_UNESCAPED_UNICODE
                                            ),
                                        ]
                                    );
                                }
                            }
                        );

                    fclose(
                        $handle
                    );
                },
                $fileName,
                [
                    'Content-Type' =>
                        'text/csv; charset=UTF-8',

                    'Cache-Control' =>
                        'no-store, no-cache, must-revalidate',
                ]
            );
    }

    /**
     * Build query resolved security alert.
     */
    private function buildQuery(array $filters): Builder
    {
        $query =
            SuperAdminNotificationSecurityAlertState::query()
                ->with([
                    'resolver',
                ])
                ->resolved();

        if (
            Schema::hasColumn(
                'super_admin_notification_security_alert_states',
                'metadata_json'
            )
        ) {
            $query
                ->when(
                    $filters[
                        'severity'
                    ]
                    !==
                    '',
                    function (Builder $query) use ($filters): void {
                        $query->whereRaw(
                            "LOWER(COALESCE(metadata_json->>'alert_severity', '')) = ?",
                            [
                                mb_strtolower(
                                    $filters[
                                        'severity'
                                    ]
                                ),
                            ]
                        );
                    }
                )
                ->when(
                    $filters[
                        'search'
                    ]
                    !==
                    '',
                    function (Builder $query) use ($filters): void {
                        $keyword =
                            '%'
                            .mb_strtolower(
                                $filters[
                                    'search'
                                ]
                            )
                            .'%';

                        $query->where(function (Builder $query) use ($keyword): void {
                            $query
                                ->whereRaw(
                                    'LOWER(alert_id) LIKE ?',
                                    [
                                        $keyword,
                                    ]
                                )
                                ->orWhereRaw(
                                    "LOWER(COALESCE(admin_note, '')) LIKE ?",
                                    [
                                        $keyword,
                                    ]
                                )
                                ->orWhereRaw(
                                    "LOWER(COALESCE(metadata_json->>'alert_title', '')) LIKE ?",
                                    [
                                        $keyword,
                                    ]
                                )
                                ->orWhereRaw(
                                    "LOWER(COALESCE(metadata_json->>'alert_severity', '')) LIKE ?",
                                    [
                                        $keyword,
                                    ]
                                )
                                ->orWhereRaw(
                                    "LOWER(COALESCE(metadata_json->>'resolved_ip', '')) LIKE ?",
                                    [
                                        $keyword,
                                    ]
                                )
                                ->orWhereHas(
                                    'resolver',
                                    function (Builder $userQuery) use ($keyword): void {
                                        $userQuery
                                            ->whereRaw(
                                                'LOWER(name) LIKE ?',
                                                [
                                                    $keyword,
                                                ]
                                            )
                                            ->orWhereRaw(
                                                'LOWER(email) LIKE ?',
                                                [
                                                    $keyword,
                                                ]
                                            );
                                    }
                                );
                        });
                    }
                );
        }

        return $query
            ->when(
                $filters[
                    'user_id'
                ]
                >
                0,
                fn (Builder $query) =>
                    $query->where(
                        'resolved_by',
                        $filters[
                            'user_id'
                        ]
                    )
            )
            ->when(
                $filters[
                    'date_from'
                ]
                !==
                '',
                fn (Builder $query) =>
                    $query->whereDate(
                        'resolved_at',
                        '>=',
                        $filters[
                            'date_from'
                        ]
                    )
            )
            ->when(
                $filters[
                    'date_to'
                ]
                !==
                '',
                fn (Builder $query) =>
                    $query->whereDate(
                        'resolved_at',
                        '<=',
                        $filters[
                            'date_to'
                        ]
                    )
            );
    }

    /**
     * Ambil filter request.
     *
     * @return array<string, mixed>
     */
    private function filters(Request $request): array
    {
        return [
            'search' =>
                trim(
                    $request
                        ->string(
                            'search'
                        )
                        ->toString()
                ),

            'severity' =>
                trim(
                    $request
                        ->string(
                            'severity'
                        )
                        ->toString()
                ),

            'user_id' =>
                $request->integer(
                    'user_id'
                ),

            'date_from' =>
                trim(
                    $request
                        ->string(
                            'date_from'
                        )
                        ->toString()
                ),

            'date_to' =>
                trim(
                    $request
                        ->string(
                            'date_to'
                        )
                        ->toString()
                ),
        ];
    }

    /**
     * Statistik resolved security alert.
     *
     * @return array<string, int>
     */
    private function stats(): array
    {
        if (! Schema::hasTable('super_admin_notification_security_alert_states')) {
            return [
                'total' =>
                    0,

                'today' =>
                    0,

                'critical' =>
                    0,

                'warning' =>
                    0,

                'uniqueResolvers' =>
                    0,
            ];
        }

        return [
            'total' =>
                SuperAdminNotificationSecurityAlertState::query()
                    ->resolved()
                    ->count(),

            'today' =>
                SuperAdminNotificationSecurityAlertState::query()
                    ->resolved()
                    ->whereDate(
                        'resolved_at',
                        now()
                            ->timezone(
                                'Asia/Jakarta'
                            )
                            ->toDateString()
                    )
                    ->count(),

            'critical' =>
                SuperAdminNotificationSecurityAlertState::query()
                    ->resolved()
                    ->whereRaw(
                        "LOWER(COALESCE(metadata_json->>'alert_severity', '')) = ?",
                        [
                            'critical',
                        ]
                    )
                    ->count(),

            'warning' =>
                SuperAdminNotificationSecurityAlertState::query()
                    ->resolved()
                    ->whereRaw(
                        "LOWER(COALESCE(metadata_json->>'alert_severity', '')) = ?",
                        [
                            'warning',
                        ]
                    )
                    ->count(),

            'uniqueResolvers' =>
                SuperAdminNotificationSecurityAlertState::query()
                    ->resolved()
                    ->whereNotNull(
                        'resolved_by'
                    )
                    ->distinct(
                        'resolved_by'
                    )
                    ->count(
                        'resolved_by'
                    ),
        ];
    }

    /**
     * Pilihan severity.
     *
     * @return array<string, string>
     */
    private function severityOptions(): array
    {
        return [
            'critical' =>
                'Critical',

            'warning' =>
                'Warning',

            'info' =>
                'Info',
        ];
    }

    /**
     * User yang pernah resolve alert.
     */
    private function users()
    {
        $userIds =
            SuperAdminNotificationSecurityAlertState::query()
                ->resolved()
                ->whereNotNull(
                    'resolved_by'
                )
                ->distinct()
                ->pluck(
                    'resolved_by'
                );

        if ($userIds->isEmpty()) {
            return collect();
        }

        return User::query()
            ->whereIn(
                'id',
                $userIds
            )
            ->orderBy(
                'name'
            )
            ->get([
                'id',
                'name',
                'email',
            ]);
    }

    /**
     * Format tanggal.
     */
    private function dateTimeLabel(mixed $value): string
    {
        if ($value === null) {
            return '-';
        }

        if (! method_exists($value, 'timezone')) {
            return (string) $value;
        }

        return $value
            ->timezone(
                'Asia/Jakarta'
            )
            ->translatedFormat(
                'd M Y, H:i'
            )
            .' WIB';
    }
}
