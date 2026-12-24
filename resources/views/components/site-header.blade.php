@props(['compact' => false])

<header class="mx-auto flex w-full max-w-6xl items-center justify-between gap-4 px-5 py-5 sm:px-8">
    <a href="{{ route('home') }}" class="group flex items-center gap-3">
        <span class="relative grid h-10 w-10 place-items-center rounded-2xl border border-brass-400/25 bg-brass-400/10 text-brass-300 transition group-hover:border-brass-400/45 group-hover:bg-brass-400/15">
            <x-hook class="h-[22px] w-[22px]" />
        </span>
        <span class="flex flex-col leading-none">
            <span class="text-[19px] font-bold tracking-tight text-mist-50">سنّارة</span>
            <span class="mt-1 text-[11px] font-medium text-mist-500">ارمي اللينك في السنّارة</span>
        </span>
    </a>

    <nav class="flex items-center gap-1 text-[13px] text-mist-400">
        @guest
            <a href="{{ route('pricing') }}" class="hidden rounded-lg px-3 py-2 transition hover:bg-white/5 hover:text-mist-100 sm:block">الأسعار</a>
            <a href="{{ route('login') }}" class="rounded-lg px-3 py-2 transition hover:bg-white/5 hover:text-mist-100">دخول</a>
            <a href="{{ route('register') }}" class="btn-primary flex items-center gap-2 rounded-xl px-3.5 py-2 text-[13px]">سجّل</a>
        @endguest

        @auth
            <a href="{{ route('downloads.index') }}" class="rounded-lg px-3 py-2 transition hover:bg-white/5 hover:text-mist-100">تنزيلاتي</a>
            @if (auth()->user()->isAdmin())
                <a href="{{ route('admin.dashboard') }}" class="rounded-lg px-3 py-2 transition hover:bg-white/5 hover:text-mist-100">الإدارة</a>
            @endif
            <a href="{{ route('pricing') }}" class="hidden rounded-lg px-3 py-2 transition hover:bg-white/5 hover:text-mist-100 sm:block">الأسعار</a>
            <span class="mx-1 hidden h-4 w-px bg-white/10 sm:block"></span>
            <span class="hidden max-w-[9rem] truncate px-2 text-[12.5px] text-mist-300 sm:block">{{ auth()->user()->name }}</span>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn-ghost rounded-xl px-3 py-2 text-[12.5px]">خروج</button>
            </form>
        @endauth
    </nav>
</header>
