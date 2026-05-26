<aside class="w-80 bg-slate-900 border-r border-white/10 hidden lg:flex flex-col">

    {{-- Logo --}}
    <div class="h-20 flex items-center justify-between px-6 border-b border-white/10">

        <div>

            <h1 class="text-2xl font-black">
                Super Admin
            </h1>

            <p class="text-xs text-gray-400">
                SaaS Management Panel
            </p>

        </div>

        <div
            class="w-12 h-12 rounded-2xl bg-violet-600 flex items-center justify-center text-xl">

            ⚡

        </div>

    </div>

    {{-- Navigation --}}
    <div class="flex-1 overflow-y-auto p-4 space-y-8">

        {{-- DASHBOARD --}}
        <div>

            <p class="text-xs uppercase tracking-widest text-gray-500 mb-3 px-3">

                Overview

            </p>

            <div class="space-y-2">

                <a href="/superadmin/dashboard"
                    class="flex items-center gap-4 px-4 py-3 rounded-2xl hover:bg-white/5 transition {{ request()->is('superadmin/dashboard') ? 'bg-violet-600' : '' }}">

                    <span class="text-xl">📊</span>

                    <span>
                        Dashboard
                    </span>

                </a>

            </div>

        </div>

        {{-- ADMIN FEATURES --}}
        <div>

            <p class="text-xs uppercase tracking-widest text-gray-500 mb-3 px-3">

                Admin Features

            </p>

            <div class="space-y-2">

                <a href="/admin/products"
                    class="flex items-center gap-4 px-4 py-3 rounded-2xl hover:bg-white/5 transition">

                    <span>📦</span>

                    <span>
                        Products
                    </span>

                </a>

                <a href="/admin/games"
                    class="flex items-center gap-4 px-4 py-3 rounded-2xl hover:bg-white/5 transition">

                    <span>🎮</span>

                    <span>
                        Games
                    </span>

                </a>

                <a href="/admin/categories"
                    class="flex items-center gap-4 px-4 py-3 rounded-2xl hover:bg-white/5 transition">

                    <span>🧩</span>

                    <span>
                        Categories
                    </span>

                </a>

                <a href="/admin/transactions"
                    class="flex items-center gap-4 px-4 py-3 rounded-2xl hover:bg-white/5 transition">

                    <span>💳</span>

                    <span>
                        Transactions
                    </span>

                </a>

                <a href="/admin/customers"
                    class="flex items-center gap-4 px-4 py-3 rounded-2xl hover:bg-white/5 transition">

                    <span>👥</span>

                    <span>
                        Customers
                    </span>

                </a>

                <a href="/admin/reports"
                    class="flex items-center gap-4 px-4 py-3 rounded-2xl hover:bg-white/5 transition">

                    <span>📈</span>

                    <span>
                        Reports
                    </span>

                </a>

            </div>

        </div>

        {{-- SYSTEM FEATURES --}}
        <div>

            <p class="text-xs uppercase tracking-widest text-gray-500 mb-3 px-3">

                System Features

            </p>

            <div class="space-y-2">

                <a href="/superadmin/admins"
                    class="flex items-center gap-4 px-4 py-3 rounded-2xl transition
                    {{ request()->is('superadmin/admins') ? 'bg-violet-600' : 'hover:bg-white/5' }}">

                    <span>🛡️</span>

                    <span>
                        Admin Management
                    </span>

                </a>

                <a href="/superadmin/licenses"
                    class="flex items-center gap-4 px-4 py-3 rounded-2xl transition
                    {{ request()->is('superadmin/licenses') ? 'bg-violet-600' : 'hover:bg-white/5' }}">

                    <span>🔑</span>

                    <span>
                        License System
                    </span>

                </a>

                <a href="/superadmin/themes"
                    class="flex items-center gap-4 px-4 py-3 rounded-2xl transition
                    {{ request()->is('superadmin/themes') ? 'bg-violet-600' : 'hover:bg-white/5' }}">

                    <span>🎨</span>

                    <span>
                        Theme Marketplace
                    </span>

                </a>

                <a href="/superadmin/logs"
                    class="flex items-center gap-4 px-4 py-3 rounded-2xl transition
                    {{ request()->is('superadmin/logs') ? 'bg-violet-600' : 'hover:bg-white/5' }}">

                    <span>📜</span>

                    <span>
                        Activity Logs
                    </span>

                </a>

                <a href="/superadmin/security"
                    class="flex items-center gap-4 px-4 py-3 rounded-2xl transition
                    {{ request()->is('superadmin/security') ? 'bg-violet-600' : 'hover:bg-white/5' }}">

                    <span>🔒</span>

                    <span>
                        Security Center
                    </span>

                </a>

                <a href="/superadmin/backups"
                    class="flex items-center gap-4 px-4 py-3 rounded-2xl transition
                    {{ request()->is('superadmin/backups') ? 'bg-violet-600' : 'hover:bg-white/5' }}">

                    <span>💾</span>

                    <span>
                        Backup System
                    </span>

                </a>

                <a href="/superadmin/monitoring"
                    class="flex items-center gap-4 px-4 py-3 rounded-2xl transition
                    {{ request()->is('superadmin/monitoring') ? 'bg-violet-600' : 'hover:bg-white/5' }}">

                    <span>🖥️</span>

                    <span>
                        Monitoring
                    </span>

                </a>

                <a href="/superadmin/analytics"
                    class="flex items-center gap-4 px-4 py-3 rounded-2xl transition
                    {{ request()->is('superadmin/analytics') ? 'bg-violet-600' : 'hover:bg-white/5' }}">

                    <span>📊</span>

                    <span>
                        Analytics
                    </span>

                </a>

            </div>

        </div>

    </div>

    {{-- Footer --}}
    <div class="p-4 border-t border-white/10">

        <div class="bg-white/5 rounded-3xl p-4">

            <div class="flex items-center gap-4">

                <img
                    src="https://i.pravatar.cc/100"
                    class="w-14 h-14 rounded-2xl">

                <div>

                    <h4 class="font-bold">
                        Super Administrator
                    </h4>

                    <p class="text-sm text-gray-400">
                        Full System Access
                    </p>

                </div>

            </div>

        </div>

    </div>

</aside>