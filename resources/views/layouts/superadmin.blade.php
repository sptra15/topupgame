<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0">

    <meta
        name="csrf-token"
        content="{{ csrf_token() }}">

    <title>
        {{ $title ?? 'Super Admin Panel - IBAYSTORE' }}
    </title>

    <style>
        [x-cloak] {
            display: none !important;
        }
    </style>

    @vite([
        'resources/css/app.css',
        'resources/js/app.js'
    ])

</head>

<body
    x-data="superadminLayoutManager()"
    x-init="initializeLayout()"
    @open-superadmin-sidebar.window="openMobileSidebar()"
    @close-superadmin-sidebar.window="closeMobileSidebar()"
    class="min-h-screen overflow-x-hidden bg-slate-950 text-white">

    {{-- =========================================================
        TOAST NOTIFICATION
    ========================================================== --}}
    @include('components.toasts.toast-container')

    <div class="app-background min-h-screen">

        {{-- =====================================================
            DESKTOP SIDEBAR
        ====================================================== --}}
        @include('components.sidebar.superadmin-sidebar')

        {{-- =====================================================
            MOBILE SIDEBAR
        ====================================================== --}}
        @include('components.sidebar.superadmin-mobile-sidebar')

        {{-- =====================================================
            MAIN WRAPPER
        ====================================================== --}}
        <div
            :class="desktopSidebarCollapsed
                ? 'lg:pl-[5.75rem]'
                : 'lg:pl-[18.5rem]'"
            class="min-h-screen w-full max-w-full transition-[padding] duration-300">

            {{-- =================================================
                TOP NAVBAR
            ================================================== --}}
            @include('components.navbar.superadmin-navbar')

            {{-- =================================================
                MAIN CONTENT
            ================================================== --}}
            <main
                :class="mobileBottomNavVisible
                    ? 'pb-28'
                    : 'pb-6'"
                class="app-page w-full max-w-full overflow-x-hidden px-4 pt-5 transition-[padding] duration-300 sm:px-5 lg:px-7 lg:pb-8 lg:pt-7">

                <div class="app-page-container">

                    @yield('content')

                </div>

            </main>

        </div>

    </div>

    {{-- =========================================================
        MOBILE BOTTOM NAVIGATION
    ========================================================== --}}
    @include('components.navbar.superadmin-bottom-navbar')

    {{-- =========================================================
        SWEETALERT SESSION
    ========================================================== --}}
    <x-ui.sweetalert-session />

    @stack('scripts')

    <script>
        function superadminLayoutManager()
        {
            return {
                desktopSidebarCollapsed:
                    false,

                mobileSidebarOpen:
                    false,

                mobileBottomNavVisible:
                    false,

                mobileScrollHideTimer:
                    null,

                mobileScrollListenerRegistered:
                    false,

                openGroups: {
                    business:
                        true,

                    content:
                        false,

                    security:
                        false,

                    configuration:
                        false,

                    operations:
                        false,
                },

                initializeLayout()
                {
                    const storedSidebarState =
                        localStorage.getItem(
                            'superadminSidebarCollapsed'
                        );

                    this.desktopSidebarCollapsed =
                        storedSidebarState ===
                        'true';

                    this.openActiveRouteGroup();

                    this.initializeMobileScrollMenu();
                },

                toggleDesktopSidebar()
                {
                    this.desktopSidebarCollapsed =
                        ! this.desktopSidebarCollapsed;

                    localStorage.setItem(
                        'superadminSidebarCollapsed',
                        String(
                            this.desktopSidebarCollapsed
                        )
                    );
                },

                openMobileSidebar()
                {
                    this.mobileSidebarOpen =
                        true;

                    this.mobileBottomNavVisible =
                        false;

                    document
                        .body
                        .classList
                        .add(
                            'overflow-hidden'
                        );
                },

                closeMobileSidebar()
                {
                    this.mobileSidebarOpen =
                        false;

                    document
                        .body
                        .classList
                        .remove(
                            'overflow-hidden'
                        );

                    this.hideMobileBottomNavSoon();
                },

                toggleGroup(group)
                {
                    this.openGroups[group] =
                        ! this.openGroups[group];
                },

                openActiveRouteGroup()
                {
                    const activeMenu =
                        document
                            .querySelector(
                                '[data-superadmin-active-menu="true"]'
                            );

                    if (! activeMenu)
                    {
                        return;
                    }

                    const group =
                        activeMenu
                            .getAttribute(
                                'data-superadmin-group'
                            );

                    if (
                        group &&
                        Object
                            .prototype
                            .hasOwnProperty
                            .call(
                                this.openGroups,
                                group
                            )
                    ) {
                        this.openGroups[group] =
                            true;
                    }
                },

                initializeMobileScrollMenu()
                {
                    if (
                        this.mobileScrollListenerRegistered
                    ) {
                        return;
                    }

                    this.mobileScrollListenerRegistered =
                        true;

                    this.mobileBottomNavVisible =
                        false;

                    window.addEventListener(
                        'scroll',
                        () => {
                            this.handleMobileScroll();
                        },
                        {
                            passive:
                                true,
                        }
                    );

                    window.addEventListener(
                        'touchmove',
                        () => {
                            this.handleMobileScroll();
                        },
                        {
                            passive:
                                true,
                        }
                    );

                    window.addEventListener(
                        'resize',
                        () => {
                            this.handleMobileResize();
                        },
                        {
                            passive:
                                true,
                        }
                    );
                },

                handleMobileScroll()
                {
                    if (
                        window.innerWidth >=
                        1024
                    ) {
                        this.mobileBottomNavVisible =
                            false;

                        return;
                    }

                    if (
                        this.mobileSidebarOpen
                    ) {
                        this.mobileBottomNavVisible =
                            false;

                        return;
                    }

                    this.mobileBottomNavVisible =
                        true;

                    this.hideMobileBottomNavSoon();
                },

                handleMobileResize()
                {
                    if (
                        window.innerWidth >=
                        1024
                    ) {
                        this.mobileBottomNavVisible =
                            false;

                        return;
                    }

                    this.mobileBottomNavVisible =
                        false;
                },

                hideMobileBottomNavSoon()
                {
                    if (
                        this.mobileScrollHideTimer
                    ) {
                        clearTimeout(
                            this.mobileScrollHideTimer
                        );
                    }

                    this.mobileScrollHideTimer =
                        setTimeout(
                            () => {
                                if (
                                    ! this.mobileSidebarOpen
                                ) {
                                    this.mobileBottomNavVisible =
                                        false;
                                }
                            },
                            1200
                        );
                },
            };
        }
    </script>

</body>

</html>
