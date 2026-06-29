@php
    $authUser =
        auth()->user();

    $userName =
        trim(
            (string) (
                $authUser?->name
                ?? 'Super Admin'
            )
        );

    $userInitials =
        collect(
            preg_split(
                '/\s+/',
                $userName
            ) ?: []
        )
            ->filter()
            ->take(2)
            ->map(
                fn (string $word): string =>
                    strtoupper(
                        substr(
                            $word,
                            0,
                            1
                        )
                    )
            )
            ->implode('');

    $userInitials =
        $userInitials !== ''
            ? $userInitials
            : 'SA';

    $topbarNotifications =
        $superadminTopbarNotifications
        ??
        [
            'total' =>
                0,

            'danger' =>
                0,

            'warning' =>
                0,

            'items' =>
                [],

            'hasItems' =>
                false,

            'notificationCenterUrl' =>
                null,
        ];

    $topbarNotificationItems =
        $topbarNotifications[
            'items'
        ]
        ??
        [];

    $topbarNotificationTotal =
        (int) (
            $topbarNotifications[
                'total'
            ]
            ??
            0
        );

    $topbarNotificationLabel =
        $topbarNotificationTotal > 99
            ? '99+'
            : (string) $topbarNotificationTotal;

    $notificationSeverityClass =
        static function (
            ?string $severity
        ): string {
            return match ($severity) {
                'danger',
                'critical' =>
                    'border-rose-400/20 bg-rose-500/10 text-rose-200',

                'warning' =>
                    'border-amber-400/20 bg-amber-500/10 text-amber-200',

                default =>
                    'border-cyan-400/20 bg-cyan-500/10 text-cyan-200',
            };
        };
@endphp

<header class="sticky top-0 z-40 border-b border-white/10 bg-slate-950/90 backdrop-blur-xl">

    <nav class="flex min-h-20 items-center justify-between gap-4 px-4 py-3 sm:px-5 lg:px-7">

        {{-- =====================================================
            LEFT
        ====================================================== --}}
        <div class="flex min-w-0 items-center gap-3">

            <button
                type="button"
                @click="openMobileSidebar()"
                aria-label="Buka sidebar super admin"
                class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl border border-white/10 bg-white/5 text-lg transition hover:border-violet-500/30 hover:bg-white/10 lg:hidden">

                ☰

            </button>

            <div class="min-w-0">

                <p class="text-2xs font-bold uppercase tracking-widest text-violet-400 sm:text-xs">

                    Super Admin Panel

                </p>

                <h2 class="mt-1 truncate text-sm font-black sm:text-base">

                    System Control Center

                </h2>

            </div>

        </div>

        {{-- =====================================================
            RIGHT
        ====================================================== --}}
        <div class="flex shrink-0 items-center gap-2 sm:gap-3">

            {{-- View Website --}}
            <a
                href="{{ route('home') }}"
                target="_blank"
                class="hidden rounded-xl border border-white/10 bg-white/5 px-4 py-3 text-xs font-bold text-gray-300 transition hover:border-violet-500/30 hover:bg-white/10 hover:text-white sm:inline-flex">

                🌐 View Website

            </a>

            {{-- User Dashboard Preview --}}
            <a
                href="{{ route('dashboard.index') }}"
                class="hidden rounded-xl border border-cyan-500/20 bg-cyan-500/10 px-4 py-3 text-xs font-bold text-cyan-300 transition hover:bg-cyan-500/20 xl:inline-flex">

                👤 User Preview

            </a>

            {{-- System Health --}}
            <a
                href="{{ route('superadmin.system-health.index') }}"
                class="hidden items-center gap-2 rounded-xl border border-green-500/20 bg-green-500/10 px-4 py-3 text-xs font-bold text-green-300 transition hover:bg-green-500/20 md:flex">

                <span class="h-2 w-2 rounded-full bg-green-400">
                </span>

                System Health

            </a>

            {{-- =================================================
                NOTIFICATION DROPDOWN
            ================================================== --}}
            <div class="relative">

                <button
                    type="button"
                    onclick="toggleDropdown('superadminNotificationDropdown')"
                    aria-label="Notifikasi super admin"
                    class="relative flex h-11 w-11 items-center justify-center rounded-xl border border-white/10 bg-white/5 transition hover:border-violet-500/30 hover:bg-white/10">

                    🔔

                    @if ($topbarNotificationTotal > 0)

                        <span class="absolute -right-1 -top-1 inline-flex min-w-5 items-center justify-center rounded-full border border-rose-300/30 bg-rose-500 px-1.5 py-0.5 text-2xs font-black leading-none text-white shadow-lg shadow-rose-500/30">
                            {{ $topbarNotificationLabel }}
                        </span>

                    @endif

                </button>

                <div
                    id="superadminNotificationDropdown"
                    class="absolute right-0 top-full mt-3 hidden w-[calc(100vw-2rem)] max-w-md overflow-hidden rounded-3xl border border-white/10 bg-slate-900 shadow-2xl animate-dropdown">

                    <div class="border-b border-white/10 bg-slate-950/60 p-4">

                        <div class="flex items-start justify-between gap-4">

                            <div>

                                <p class="text-sm font-black text-white">
                                    Notification Center
                                </p>

                                <p class="mt-1 text-xs leading-5 text-slate-400">
                                    {{ $topbarNotificationTotal > 0
                                        ? $topbarNotificationTotal.' unread active notification perlu dicek.'
                                        : 'Tidak ada notifikasi baru.' }}
                                </p>

                            </div>

                            @if (! empty($topbarNotifications['notificationCenterUrl']))

                                <a
                                    href="{{ $topbarNotifications['notificationCenterUrl'] }}"
                                    class="shrink-0 rounded-xl border border-violet-400/20 bg-violet-500/10 px-3 py-2 text-xs font-black text-violet-200 transition hover:bg-violet-500/20">
                                    Buka
                                </a>

                            @endif

                        </div>

                    </div>

                    <div class="max-h-104 overflow-y-auto">

                        @forelse ($topbarNotificationItems as $notification)

                            @php
                                $severity =
                                    $notification[
                                        'severity'
                                    ]
                                    ??
                                    'info';
                            @endphp

                            <article class="border-b border-white/10 p-4 transition hover:bg-white/4">

                                <div class="flex gap-3">

                                    <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl border text-xl {{ $notificationSeverityClass($severity) }}">
                                        {{ $notification['icon'] ?? '🔔' }}
                                    </div>

                                    <div class="min-w-0 flex-1">

                                        <div class="flex items-start justify-between gap-3">

                                            <div class="min-w-0">

                                                <p class="truncate text-sm font-black text-white">
                                                    {{ $notification['title'] ?? '-' }}
                                                </p>

                                                <p class="mt-1 line-clamp-2 text-xs leading-5 text-slate-400">
                                                    {{ $notification['message'] ?? '-' }}
                                                </p>

                                            </div>

                                            <span class="inline-flex min-w-6 shrink-0 items-center justify-center rounded-full border border-white/10 bg-white/5 px-2 py-1 text-2xs font-black text-white">
                                                {{ $notification['countLabel'] ?? ($notification['count'] ?? 1) }}
                                            </span>

                                        </div>

                                        <p class="mt-2 text-[11px] font-bold text-slate-500">
                                            {{ $notification['createdAt'] ?? '-' }}
                                        </p>

                                        <div class="mt-3 flex flex-wrap gap-2">

                                            @if (! empty($notification['url']))

                                                <a
                                                    href="{{ $notification['url'] }}"
                                                    class="inline-flex items-center justify-center rounded-xl border border-cyan-400/20 bg-cyan-500/10 px-3 py-2 text-[11px] font-black text-cyan-200 transition hover:bg-cyan-500/20">
                                                    {{ $notification['actionLabel'] ?? 'Buka' }}
                                                </a>

                                            @endif

                                            @if (
                                                Route::has('superadmin.notification-center.mark-read')
                                                &&
                                                ! empty($notification['id'])
                                            )

                                                <form
                                                    method="POST"
                                                    action="{{ route('superadmin.notification-center.mark-read') }}">
                                                    @csrf

                                                    <input
                                                        type="hidden"
                                                        name="notification_id"
                                                        value="{{ $notification['id'] }}">

                                                    <button
                                                        type="submit"
                                                        class="inline-flex items-center justify-center rounded-xl border border-emerald-400/20 bg-emerald-500/10 px-3 py-2 text-[11px] font-black text-emerald-200 transition hover:bg-emerald-500/20">
                                                        Mark Read
                                                    </button>

                                                </form>

                                            @endif

                                        </div>

                                    </div>

                                </div>

                            </article>

                        @empty

                            <div class="p-8 text-center">

                                <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-3xl border border-emerald-400/20 bg-emerald-500/10 text-2xl">
                                    ✅
                                </div>

                                <p class="mt-4 font-black text-white">
                                    Semua Aman
                                </p>

                                <p class="mx-auto mt-2 max-w-xs text-sm leading-6 text-slate-400">
                                    Belum ada unread active notification yang membutuhkan tindakan cepat.
                                </p>

                            </div>

                        @endforelse

                    </div>

                    @if (! empty($topbarNotifications['notificationCenterUrl']))

                        <div class="border-t border-white/10 bg-slate-950/60 p-3">

                            <a
                                href="{{ $topbarNotifications['notificationCenterUrl'] }}"
                                class="flex w-full items-center justify-center rounded-2xl bg-violet-600 px-4 py-3 text-sm font-black text-white transition hover:bg-violet-500">
                                Lihat Semua Notifikasi
                            </a>

                        </div>

                    @endif

                </div>

            </div>

            {{-- =================================================
                PROFILE DROPDOWN
            ================================================== --}}
            <div class="relative">

                <button
                    type="button"
                    onclick="toggleDropdown('superadminProfileDropdown')"
                    aria-label="Buka profil super admin"
                    class="dropdown-trigger flex items-center gap-2 rounded-xl border border-white/10 bg-white/5 p-1.5 pr-2 transition hover:border-violet-500/30 hover:bg-white/10 sm:p-2 sm:pr-3">

                    <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-violet-500/20 text-xs font-black text-violet-300 sm:h-10 sm:w-10 sm:text-sm">

                        {{ $userInitials }}

                    </div>

                    <div class="hidden min-w-0 text-left lg:block">

                        <p class="max-w-36 truncate text-sm font-black">

                            {{ $userName }}

                        </p>

                        <p class="max-w-36 truncate text-xs text-violet-300">

                            Full System Access

                        </p>

                    </div>

                    <span class="hidden text-xs text-gray-400 lg:block">

                        ▼

                    </span>

                </button>

                <div
                    id="superadminProfileDropdown"
                    class="absolute right-0 top-full mt-3 hidden w-[calc(100vw-2rem)] max-w-xs overflow-hidden rounded-3xl border border-white/10 bg-slate-900 p-3 shadow-2xl animate-dropdown">

                    <div class="rounded-2xl border border-white/10 bg-white/5 p-4">

                        <div class="flex items-center gap-3">

                            <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-violet-500/20 text-sm font-black text-violet-300">

                                {{ $userInitials }}

                            </div>

                            <div class="min-w-0">

                                <p class="truncate font-black">

                                    {{ $userName }}

                                </p>

                                <p class="mt-1 truncate text-xs text-gray-400">

                                    {{ $authUser?->email }}

                                </p>

                            </div>

                        </div>

                        <span class="mt-3 inline-flex rounded-full border border-violet-500/20 bg-violet-500/10 px-3 py-1 text-2xs font-bold text-violet-300">

                            Super Administrator

                        </span>

                    </div>

                    <div class="mt-2 space-y-1">

                        <a
                            href="{{ route('admin.dashboard') }}"
                            class="flex items-center gap-3 rounded-2xl px-4 py-3 text-sm font-semibold text-gray-200 transition hover:bg-white/5 hover:text-white">

                            <span>
                                🧰
                            </span>

                            Admin Panel

                        </a>

                        <a
                            href="{{ route('dashboard.index') }}"
                            class="flex items-center gap-3 rounded-2xl px-4 py-3 text-sm font-semibold text-cyan-300 transition hover:bg-cyan-500/10">

                            <span>
                                👤
                            </span>

                            User Dashboard Preview

                        </a>

                        <a
                            href="{{ route('superadmin.integrations.index') }}"
                            class="flex items-center gap-3 rounded-2xl px-4 py-3 text-sm font-semibold text-gray-200 transition hover:bg-white/5 hover:text-white">

                            <span>
                                🔌
                            </span>

                            API Integrations

                        </a>

                        <a
                            href="{{ route('superadmin.system-settings.index') }}"
                            class="flex items-center gap-3 rounded-2xl px-4 py-3 text-sm font-semibold text-gray-200 transition hover:bg-white/5 hover:text-white">

                            <span>
                                ⚙️
                            </span>

                            System Settings

                        </a>

                    </div>

                    <div class="my-2 border-t border-white/10">
                    </div>

                    <form
                        method="POST"
                        action="{{ route('logout') }}">

                        @csrf

                        <button
                            type="submit"
                            class="flex w-full items-center gap-3 rounded-2xl px-4 py-3 text-left text-sm font-semibold text-red-400 transition hover:bg-red-500/10">

                            <span>
                                🚪
                            </span>

                            Logout

                        </button>

                    </form>

                </div>

            </div>

        </div>

    </nav>

</header>
