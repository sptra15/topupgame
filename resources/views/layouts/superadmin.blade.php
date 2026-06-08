<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0">

    <title>
        {{ $title ?? 'Super Admin Panel' }}
    </title>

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
        DESKTOP SIDEBAR
    ========================================================== --}}
    @include('components.sidebar.superadmin-sidebar')

    {{-- =========================================================
        MOBILE SIDEBAR
    ========================================================== --}}
    @include('components.sidebar.superadmin-mobile-sidebar')

    {{-- =========================================================
        MAIN WRAPPER
    ========================================================== --}}
    <div
        :class="desktopSidebarCollapsed
            ? 'lg:pl-23'
            : 'lg:pl-74'"
        class="min-h-screen w-full max-w-full transition-[padding] duration-300">

        {{-- =====================================================
            TOP NAVBAR
        ====================================================== --}}
        @include('components.navbar.superadmin-navbar')

        {{-- =====================================================
            MAIN CONTENT
        ====================================================== --}}
        <main class="w-full max-w-full overflow-x-hidden px-4 pb-28 pt-5 sm:px-5 lg:px-7 lg:pb-8 lg:pt-7">

            @yield('content')

        </main>

    </div>

    <script>
        function superadminLayoutManager()
        {
            return {
                desktopSidebarCollapsed:
                    false,

                mobileSidebarOpen:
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
                        storedSidebarState === 'true';

                    this.openActiveRouteGroup();
                },

                toggleDesktopSidebar()
                {
                    this.desktopSidebarCollapsed =
                        !this.desktopSidebarCollapsed;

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

                    document.body.classList.add(
                        'overflow-hidden'
                    );
                },

                closeMobileSidebar()
                {
                    this.mobileSidebarOpen =
                        false;

                    document.body.classList.remove(
                        'overflow-hidden'
                    );
                },

                toggleGroup(group)
                {
                    this.openGroups[group] =
                        !this.openGroups[group];
                },

                openActiveRouteGroup()
                {
                    const activeMenu =
                        document.querySelector(
                            '[data-superadmin-active-menu="true"]'
                        );

                    if (!activeMenu)
                    {
                        return;
                    }

                    const group =
                        activeMenu.getAttribute(
                            'data-superadmin-group'
                        );

                    if (
                        group &&
                        Object.prototype.hasOwnProperty
                            .call(
                                this.openGroups,
                                group
                            )
                    )
                    {
                        this.openGroups[group] =
                            true;
                    }
                },
            };
        }
    </script>

    <x-ui.sweetalert-session />

</body>

</html>
