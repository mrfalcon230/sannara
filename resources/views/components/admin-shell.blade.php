@props(['title' => 'الإدارة', 'active' => 'dashboard'])

<x-layouts.app :title="$title.' · إدارة سنّارة'">
    <div class="relative isolate min-h-screen overflow-hidden">
        <div aria-hidden="true" class="pointer-events-none absolute inset-0 -z-10">
            <div class="hero-glow absolute inset-x-0 top-0 h-[320px]"></div>
        </div>

        <x-site-header />

        <div class="mx-auto flex w-full max-w-6xl flex-col gap-6 px-5 pb-24 pt-4 sm:flex-row sm:px-8">
            <aside class="w-full shrink-0 sm:w-[196px]">
                <nav class="surface flex gap-1 overflow-x-auto rounded-2xl p-1.5 text-[12.5px] sm:flex-col sm:overflow-visible">
                    @foreach ([
                        'dashboard' => ['label' => 'نظرة عامة', 'route' => 'admin.dashboard'],
                        'users' => ['label' => 'المستخدمين', 'route' => 'admin.users'],
                        'subscriptions' => ['label' => 'الاشتراكات', 'route' => 'admin.subscriptions'],
                        'downloads' => ['label' => 'التنزيلات', 'route' => 'admin.downloads'],
                        'settings' => ['label' => 'الإعدادات', 'route' => 'admin.settings'],
                        'audit' => ['label' => 'سجل التغييرات', 'route' => 'admin.audit'],
                    ] as $key => $item)
                        <a href="{{ route($item['route']) }}"
                           class="shrink-0 rounded-xl px-3 py-2 transition {{ $active === $key ? 'bg-brass-400/10 text-brass-300' : 'text-mist-400 hover:bg-white/5 hover:text-mist-100' }}">
                            {{ $item['label'] }}
                        </a>
                    @endforeach
                </nav>
            </aside>

            <main class="min-w-0 flex-1">
                <div class="flex items-center justify-between gap-3">
                    <h1 class="text-[20px] font-bold tracking-tight text-mist-50">{{ $title }}</h1>
                    @isset($actions){{ $actions }}@endisset
                </div>

                @if (session('status'))
                    <div class="mt-4 rounded-xl border border-teal-400/25 bg-teal-400/[0.08] px-3.5 py-2.5 text-[12.5px] text-teal-400">
                        {{ session('status') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="mt-4 rounded-xl border border-red-400/25 bg-red-500/[0.08] px-3.5 py-2.5 text-[12.5px] text-red-200">
                        <ul class="space-y-1">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="mt-5">
                    {{ $slot }}
                </div>
            </main>
        </div>
    </div>
</x-layouts.app>
