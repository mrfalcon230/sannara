@props(['title', 'subtitle' => null])

<x-layouts.app :title="$title.' · سنّارة'">
    <div class="relative isolate flex min-h-screen flex-col overflow-hidden">
        <div aria-hidden="true" class="pointer-events-none absolute inset-0 -z-10">
            <div class="hero-glow absolute inset-x-0 top-0 h-[520px]"></div>
            <div class="grid-veil absolute inset-x-0 top-0 h-[520px]"></div>
        </div>

        <x-site-header />

        <main class="flex flex-1 items-start justify-center px-5 pb-20 pt-6 sm:pt-12">
            <div class="w-full max-w-[420px]">
                <div class="auth-card rounded-[24px] p-6 sm:p-7">
                    <h1 class="text-[20px] font-bold text-mist-50">{{ $title }}</h1>
                    @if ($subtitle)
                        <p class="mt-1.5 text-[13px] leading-relaxed text-mist-500">{{ $subtitle }}</p>
                    @endif

                    @if (session('status'))
                        <div class="mt-4 rounded-xl border border-teal-400/25 bg-teal-400/[0.08] px-3.5 py-2.5 text-[12.5px] text-teal-400">
                            {{ session('status') }}
                        </div>
                    @endif

                    <div class="mt-5">
                        {{ $slot }}
                    </div>
                </div>

                @isset($footer)
                    <div class="mt-4 text-center text-[12.5px] text-mist-500">{{ $footer }}</div>
                @endisset
            </div>
        </main>
    </div>
</x-layouts.app>
