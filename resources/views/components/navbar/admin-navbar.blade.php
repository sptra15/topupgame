<nav class="h-20 border-b border-white/10 bg-slate-900 px-6 flex items-center justify-between">

    {{-- Left --}}
    <div>

        <h2 class="text-2xl font-bold">
            Admin Dashboard
        </h2>

        <p class="text-sm text-gray-400">
            Website Management System
        </p>

    </div>

    {{-- Right --}}
    <div class="flex items-center gap-4">

        {{-- Notification Dropdown --}}
        <x-dropdowns.dropdown id="notificationDropdown">

            {{-- Trigger --}}
            <x-slot name="trigger">

                <button
                    onclick="toggleDropdown('notificationDropdown')"
                    class="dropdown-trigger relative w-12 h-12 rounded-2xl bg-white/5 hover:bg-white/10 transition">

                    🔔

                    {{-- Notification Dot --}}
                    <span
                        class="absolute top-2 right-2 w-3 h-3 rounded-full bg-red-500">
                    </span>

                </button>

            </x-slot>

            {{-- Content --}}
            <div class="p-3">

                <div class="px-4 py-3">

                    <h3 class="font-bold text-lg">
                        Notifications
                    </h3>

                </div>

                <x-dropdowns.dropdown-divider/>

                <x-dropdowns.dropdown-item
                    icon="💳"
                    title="Transaksi Baru"
                    description="Ada transaksi baru masuk"/>

                <x-dropdowns.dropdown-item
                    icon="👤"
                    title="User Baru"
                    description="1 user baru mendaftar"/>

                <x-dropdowns.dropdown-item
                    icon="⚠️"
                    title="Server Warning"
                    description="CPU usage meningkat"/>

            </div>

        </x-dropdowns.dropdown>

        {{-- Profile Dropdown --}}
        <x-dropdowns.dropdown id="profileDropdown">

            {{-- Trigger --}}
            <x-slot name="trigger">

                <button
                    onclick="toggleDropdown('profileDropdown')"
                    class="dropdown-trigger flex items-center gap-3 px-3 py-2 rounded-2xl bg-white/5 hover:bg-white/10 transition">

                    <img
                        src="https://i.pravatar.cc/100"
                        class="w-12 h-12 rounded-2xl">

                    <div class="hidden lg:block text-left">

                        <h4 class="font-semibold">
                            Admin
                        </h4>

                        <p class="text-xs text-gray-400">
                            Administrator
                        </p>

                    </div>

                </button>

            </x-slot>

            {{-- Content --}}
            <div class="p-3">

                <x-dropdowns.dropdown-item
                    href="/dashboard/profile"
                    icon="👤"
                    title="My Profile"
                    description="Kelola profil akun"/>

                <x-dropdowns.dropdown-item
                    href="/dashboard/settings"
                    icon="⚙️"
                    title="Settings"
                    description="Pengaturan dashboard"/>

                <x-dropdowns.dropdown-divider/>

                <x-dropdowns.dropdown-item
                    href="/logout"
                    icon="🚪"
                    title="Logout"
                    description="Keluar dari dashboard"/>

            </div>

        </x-dropdowns.dropdown>

    </div>

</nav>