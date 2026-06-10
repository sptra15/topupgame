@php
    $authUser =
        auth()->user();

    $isSuperAdmin =
        $authUser?->hasRole(
            'super_admin'
        ) ?? false;

    $userName =
        trim(
            (string) (
                $authUser?->name
                ?? 'Administrator'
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
            : 'A';

    $roleLabel =
        $isSuperAdmin
            ? 'Super Admin Access'
            : 'Administrator';

    $roleClass =
        $isSuperAdmin
            ? 'border-violet-500/20 bg-violet-500/10 text-violet-300'
            : 'border-green-500/20 bg-green-500/10 text-green-300';
@endphp

<header class="sticky top-0 z-40 border-b border-white/10 bg-slate-950/90 backdrop-blur-xl">

    <nav class="flex min-w-0 items-center justify-between gap-3 px-4 py-3 sm:px-5 lg:px-6 xl:px-8">

        {{-- =====================================================
            LEFT
        ====================================================== --}}
        <div class="flex min-w-0 items-center gap-3">

            <button
                type="button"
                onclick="openAdminMobileSidebar()"
                aria-label="Buka menu admin"
                class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl border border-white/10 bg-white/5 text-lg transition hover:border-violet-500/30 hover:bg-white/10 lg:hidden">

                ☰

            </button>

            <div class="min-w-0">

                <p class="text-[10px] font-semibold uppercase tracking-widest text-violet-400 sm:text-xs">

                    Admin Operations

                </p>

                <h1 class="truncate text-base font-black sm:text-lg">

                    Operational Dashboard

                </h1>

            </div>

        </div>

        {{-- =====================================================
            RIGHT
        ====================================================== --}}
        <div class="flex shrink-0 items-center gap-2">

            {{-- Website --}}
            <a
                href="{{ route('home') }}"
                target="_blank"
                aria-label="Buka website"
                class="hidden h-10 w-10 items-center justify-center rounded-xl border border-white/10 bg-white/5 text-lg transition hover:border-violet-500/30 hover:bg-white/10 min-[390px]:flex sm:h-11 sm:w-11 sm:rounded-2xl">

                🌐

            </a>

            {{-- Supplier Products --}}
            @can('supplier-products.view')

                <a
                    href="{{ route('admin.supplier-products.index') }}"
                    aria-label="Supplier products"
                    class="hidden h-10 w-10 items-center justify-center rounded-xl border border-white/10 bg-white/5 text-lg transition hover:border-violet-500/30 hover:bg-white/10 min-[430px]:flex sm:h-11 sm:w-11 sm:rounded-2xl">

                    🔄

                </a>

            @endcan

            {{-- Notifications Preview --}}
            <button
                type="button"
                onclick="showToast('info', 'Notification center admin akan dihubungkan pada tahap backend berikutnya.')"
                aria-label="Notifikasi admin"
                class="hidden h-10 w-10 items-center justify-center rounded-xl border border-white/10 bg-white/5 text-lg transition hover:border-violet-500/30 hover:bg-white/10 min-[360px]:flex sm:h-11 sm:w-11 sm:rounded-2xl">

                🔔

            </button>

            {{-- =================================================
                PROFILE DROPDOWN
            ================================================== --}}
            <div class="relative">

                <button
                    type="button"
                    onclick="toggleDropdown('adminProfileDropdown')"
                    class="dropdown-trigger flex items-center gap-2 rounded-xl border border-white/10 bg-white/5 p-1.5 pr-2 transition hover:border-violet-500/30 hover:bg-white/10 sm:rounded-2xl sm:p-2 sm:pr-3">

                    <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-violet-600 text-xs font-black sm:h-10 sm:w-10 sm:text-sm">

                        {{ $userInitials }}

                    </div>

                    <div class="hidden min-w-0 text-left md:block">

                        <p class="max-w-36 truncate text-sm font-black">

                            {{ $userName }}

                        </p>

                        <p class="max-w-36 truncate text-xs text-gray-500">

                            {{ $roleLabel }}

                        </p>

                    </div>

                    <span class="hidden text-xs text-gray-400 md:block">

                        ▼

                    </span>

                </button>

                <div
                    id="adminProfileDropdown"
                    class="absolute right-0 top-full mt-3 hidden w-[calc(100vw-2rem)] max-w-xs overflow-hidden rounded-3xl border border-white/10 bg-slate-900 p-3 shadow-2xl animate-dropdown">

                    <div class="rounded-2xl border border-white/10 bg-white/5 p-4">

                        <div class="flex items-center gap-3">

                            <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-violet-600 text-sm font-black">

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

                        <span class="mt-3 inline-flex rounded-full border px-3 py-1 text-[10px] font-bold {{ $roleClass }}">

                            {{ $roleLabel }}

                        </span>

                    </div>

                    <div class="mt-2 space-y-1">

                        <a
                            href="{{ route('home') }}"
                            target="_blank"
                            class="flex items-center gap-3 rounded-2xl px-4 py-3 text-sm font-semibold text-gray-200 transition hover:bg-white/5 hover:text-white">

                            <span>
                                🌐
                            </span>

                            Buka Website

                        </a>

                        @if ($isSuperAdmin)

                            <a
                                href="{{ route('superadmin.dashboard') }}"
                                class="flex items-center gap-3 rounded-2xl px-4 py-3 text-sm font-semibold text-violet-300 transition hover:bg-violet-500/10">

                                <span>
                                    🛡️
                                </span>

                                Super Admin Panel

                            </a>

                            <a
                                href="{{ route('dashboard.index') }}"
                                class="flex items-center gap-3 rounded-2xl px-4 py-3 text-sm font-semibold text-cyan-300 transition hover:bg-cyan-500/10">

                                <span>
                                    👤
                                </span>

                                User Dashboard Preview

                            </a>

                        @endif

                        <button
                            type="button"
                            onclick="showToast('info', 'Halaman profile admin akan dihubungkan pada tahap backend berikutnya.')"
                            class="flex w-full items-center gap-3 rounded-2xl px-4 py-3 text-left text-sm font-semibold text-gray-200 transition hover:bg-white/5 hover:text-white">

                            <span>
                                ⚙️
                            </span>

                            Profile Admin

                        </button>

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
