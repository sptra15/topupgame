@php
    $authUser =
        auth()->user();

    $isLoggedIn =
        auth()->check();
@endphp

<nav class="fixed inset-x-0 bottom-0 z-40 border-t border-white/10 bg-slate-950/95 px-2 pb-[calc(0.5rem+env(safe-area-inset-bottom))] pt-2 backdrop-blur-xl lg:hidden">

    <div class="mx-auto grid max-w-lg grid-cols-4 gap-1">

        <a
            href="{{ route('home') }}"
            class="flex min-w-0 flex-col items-center justify-center gap-1 rounded-xl px-1 py-2 text-[10px] font-semibold transition min-[380px]:rounded-2xl min-[380px]:px-2 min-[380px]:py-2.5 min-[380px]:text-xs
                {{ request()->routeIs('home')
                    ? 'bg-violet-600 text-white'
                    : 'text-gray-400 hover:bg-white/5 hover:text-white' }}">

            <span class="text-base min-[380px]:text-lg">
                🏠
            </span>

            <span class="truncate">
                Home
            </span>

        </a>

        <a
            href="{{ route('games.index') }}"
            class="flex min-w-0 flex-col items-center justify-center gap-1 rounded-xl px-1 py-2 text-[10px] font-semibold transition min-[380px]:rounded-2xl min-[380px]:px-2 min-[380px]:py-2.5 min-[380px]:text-xs
                {{ request()->routeIs('games.*')
                    ? 'bg-violet-600 text-white'
                    : 'text-gray-400 hover:bg-white/5 hover:text-white' }}">

            <span class="text-base min-[380px]:text-lg">
                🎮
            </span>

            <span class="truncate">
                Games
            </span>

        </a>

        <a
            href="{{ route('promo.index') }}"
            class="flex min-w-0 flex-col items-center justify-center gap-1 rounded-xl px-1 py-2 text-[10px] font-semibold transition min-[380px]:rounded-2xl min-[380px]:px-2 min-[380px]:py-2.5 min-[380px]:text-xs
                {{ request()->routeIs('promo.*')
                    ? 'bg-violet-600 text-white'
                    : 'text-gray-400 hover:bg-white/5 hover:text-white' }}">

            <span class="text-base min-[380px]:text-lg">
                🎁
            </span>

            <span class="truncate">
                Promo
            </span>

        </a>

        @auth

            <a
                href="{{ route('panel') }}"
                class="flex min-w-0 flex-col items-center justify-center gap-1 rounded-xl px-1 py-2 text-[10px] font-semibold text-gray-400 transition hover:bg-white/5 hover:text-white min-[380px]:rounded-2xl min-[380px]:px-2 min-[380px]:py-2.5 min-[380px]:text-xs">

                <span class="text-base min-[380px]:text-lg">
                    👤
                </span>

                <span class="truncate">
                    Panel
                </span>

            </a>

        @else

            <a
                href="{{ route('login') }}"
                class="flex min-w-0 flex-col items-center justify-center gap-1 rounded-xl px-1 py-2 text-[10px] font-semibold transition min-[380px]:rounded-2xl min-[380px]:px-2 min-[380px]:py-2.5 min-[380px]:text-xs
                    {{ request()->routeIs('login')
                        ? 'bg-violet-600 text-white'
                        : 'text-gray-400 hover:bg-white/5 hover:text-white' }}">

                <span class="text-base min-[380px]:text-lg">
                    👤
                </span>

                <span class="truncate">
                    Login
                </span>

            </a>

        @endauth

    </div>

</nav>
