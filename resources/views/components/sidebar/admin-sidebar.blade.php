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
@endphp

<aside class="hidden min-h-screen w-72 shrink-0 border-r border-white/10 bg-slate-950/92 lg:block">

    <div class="sticky top-0 flex h-screen flex-col overflow-y-auto px-4 py-5">

        {{-- =====================================================
            BRAND
        ====================================================== --}}
        <x-ui.brand
            :href="route('admin.dashboard')"
            subtitle="Admin Operations"
        />

        {{-- =====================================================
            WEBSITE PREVIEW
        ====================================================== --}}
        <a
            href="{{ route('home') }}"
            target="_blank"
            class="mt-6 flex items-center justify-center gap-2 rounded-2xl border border-cyan-500/20 bg-cyan-500/10 px-4 py-3 text-sm font-black text-cyan-300 transition hover:bg-cyan-500/20">

            🌐 Buka Website

        </a>

        {{-- =====================================================
            NAVIGATION
        ====================================================== --}}
        <div class="responsive-scroll mt-7 min-h-0 flex-1 overflow-y-auto pr-1">

            <x-sidebar.admin-navigation />

        </div>

        {{-- =====================================================
            SUPER ADMIN RETURN BUTTON
        ====================================================== --}}
        @if ($isSuperAdmin)

            <a
                href="{{ route('superadmin.dashboard') }}"
                class="mt-5 flex items-center justify-center gap-2 rounded-2xl border border-violet-500/20 bg-violet-500/10 px-4 py-3 text-center text-sm font-black text-violet-300 transition hover:bg-violet-500/20">

                ← Super Admin Panel

            </a>

        @endif

        {{-- =====================================================
            PROFILE SUMMARY
        ====================================================== --}}
        <article class="mt-5 rounded-3xl border border-white/10 bg-white/5 p-4">

            <div class="flex items-center gap-3">

                <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-violet-600 text-sm font-black">

                    {{ $userInitials }}

                </div>

                <div class="min-w-0">

                    <p class="truncate text-sm font-black text-white">

                        {{ $userName }}

                    </p>

                    <p class="mt-1 truncate text-xs text-gray-500">

                        {{ $roleLabel }}

                    </p>

                </div>

            </div>

        </article>

    </div>

</aside>
