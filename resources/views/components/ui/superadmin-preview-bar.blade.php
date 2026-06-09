@if (auth()->user()?->hasRole('super_admin'))

    <div class="border-b border-violet-500/20 bg-violet-500/10">

        <div class="mx-auto flex w-full max-w-7xl flex-col gap-3 px-4 py-3 sm:flex-row sm:items-center sm:justify-between sm:px-6 lg:px-8">

            <div class="flex items-start gap-3">

                <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-2xl border border-violet-500/20 bg-violet-500/10">
                    👁️
                </div>

                <div>

                    <p class="text-sm font-black text-violet-200">
                        Mode Preview Super Admin
                    </p>

                    <p class="mt-1 text-xs leading-relaxed text-violet-100/70">
                        Anda sedang melihat dashboard dari sisi customer. Perubahan data tertentu tetap dibatasi untuk menjaga keamanan sistem.
                    </p>

                </div>

            </div>

            <a
                href="{{ route('superadmin.dashboard') }}"
                class="inline-flex shrink-0 items-center justify-center gap-2 rounded-2xl border border-violet-500/20 bg-violet-500/10 px-4 py-2.5 text-sm font-black text-violet-200 transition hover:bg-violet-500/20">

                ← Kembali ke Super Admin Panel

            </a>

        </div>

    </div>

@endif
