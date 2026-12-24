<x-layouts.app>
    <div class="relative isolate min-h-screen overflow-hidden">
        <div aria-hidden="true" class="pointer-events-none absolute inset-0 -z-10">
            <div class="hero-glow absolute inset-x-0 top-0 h-[640px]"></div>
            <div class="grid-veil absolute inset-x-0 top-0 h-[720px]"></div>
        </div>

        <header class="mx-auto flex w-full max-w-6xl items-center justify-between gap-4 px-5 py-5 sm:px-8">
            <a href="/" class="group flex items-center gap-3">
                <span class="relative grid h-10 w-10 place-items-center rounded-2xl border border-brass-400/25 bg-brass-400/10 text-brass-300 transition group-hover:border-brass-400/45 group-hover:bg-brass-400/15">
                    <x-hook class="h-[22px] w-[22px]" />
                </span>
                <span class="flex flex-col leading-none">
                    <span class="text-[19px] font-bold tracking-tight text-mist-50">سنّارة</span>
                    <span class="mt-1 text-[11px] font-medium text-mist-500">ارمي اللينك في السنّارة</span>
                </span>
            </a>

            <nav class="flex items-center gap-1 text-[13px] text-mist-400">
                <a href="#how" class="hidden rounded-lg px-3 py-2 transition hover:bg-white/5 hover:text-mist-100 sm:block">كيف يعمل</a>
                <a href="#selfhost" class="hidden rounded-lg px-3 py-2 transition hover:bg-white/5 hover:text-mist-100 sm:block">شغّله عندك</a>
                <a href="https://github.com/USERNAME/sannara" class="btn-ghost flex items-center gap-2 rounded-xl px-3 py-2 text-[13px] font-medium">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 .297c-6.63 0-12 5.373-12 12 0 5.303 3.438 9.8 8.205 11.385.6.113.82-.258.82-.577 0-.285-.01-1.04-.015-2.04-3.338.724-4.042-1.61-4.042-1.61C4.422 18.07 3.633 17.7 3.633 17.7c-1.087-.744.084-.729.084-.729 1.205.084 1.838 1.236 1.838 1.236 1.07 1.835 2.809 1.305 3.495.998.108-.776.417-1.305.76-1.605-2.665-.3-5.466-1.332-5.466-5.93 0-1.31.465-2.38 1.235-3.22-.135-.303-.54-1.523.105-3.176 0 0 1.005-.322 3.3 1.23.96-.267 1.98-.399 3-.405 1.02.006 2.04.138 3 .405 2.28-1.552 3.285-1.23 3.285-1.23.645 1.653.24 2.873.12 3.176.765.84 1.23 1.91 1.23 3.22 0 4.61-2.805 5.625-5.475 5.92.42.36.81 1.096.81 2.22 0 1.606-.015 2.896-.015 3.286 0 .315.21.69.825.57C20.565 22.092 24 17.592 24 12.297c0-6.627-5.373-12-12-12" /></svg>
                    <span class="hidden sm:inline">GitHub</span>
                </a>
            </nav>
        </header>

        <main class="mx-auto w-full max-w-3xl px-5 pb-20 pt-8 sm:px-8 sm:pt-14">
            <div x-data="sannara()" class="flex flex-col items-center">
                <a href="#selfhost" class="inline-flex items-center gap-2 rounded-full border border-white/10 bg-white/[0.03] px-3 py-1.5 text-[11.5px] font-medium text-mist-400 transition hover:border-white/20 hover:text-mist-200">
                    <span class="relative flex h-1.5 w-1.5">
                        <span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-teal-400 opacity-60"></span>
                        <span class="relative inline-flex h-1.5 w-1.5 rounded-full bg-teal-400"></span>
                    </span>
                    مفتوح المصدر · يشتغل على سيرفرك
                </a>

                <h1 class="mt-7 text-center text-[34px] font-bold leading-[1.25] tracking-tight text-mist-50 sm:text-[52px] sm:leading-[1.15]">
                    نزّل <span class="bg-gradient-to-l from-brass-300 to-brass-500 bg-clip-text text-transparent">أي فيديو</span> من أي موقع
                </h1>

                <p class="mt-4 max-w-[33rem] text-center text-[14.5px] leading-[1.85] text-mist-400 sm:text-[15.5px]">
                    الصق اللينك، اختار الجودة، والملف يستقر على جهازك. من غير إعلانات، من غير تسجيل، ومن غير ما نحتفظ بحاجة.
                </p>

                <form @submit.prevent="probe()" class="mt-8 w-full">
                    <div class="surface rounded-[26px] p-2 transition-colors focus-within:border-brass-400/35">
                        <div class="flex flex-col gap-2 sm:flex-row sm:items-center">
                            <div class="flex min-w-0 flex-1 items-center gap-2.5 px-3">
                                <svg class="h-[18px] w-[18px] shrink-0 text-mist-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true">
                                    <path d="M10 13a5 5 0 0 0 7.07 0l2.83-2.83a5 5 0 0 0-7.07-7.07L11.5 4.4" />
                                    <path d="M14 11a5 5 0 0 0-7.07 0L4.1 13.83a5 5 0 0 0 7.07 7.07l1.33-1.33" />
                                </svg>
                                <input
                                    x-model="url"
                                    @input="onInput()"
                                    type="url"
                                    dir="ltr"
                                    inputmode="url"
                                    autocomplete="off"
                                    spellcheck="false"
                                    placeholder="https://www.youtube.com/watch?v=…"
                                    class="h-12 min-w-0 flex-1 bg-transparent text-[15px] text-mist-50 placeholder:text-mist-600 focus:outline-none"
                                    aria-label="لينك الفيديو"
                                >
                                <button
                                    type="button"
                                    x-show="!url"
                                    @click="paste()"
                                    class="shrink-0 rounded-lg px-2 py-1 text-[12px] font-medium text-mist-500 transition hover:bg-white/5 hover:text-mist-200"
                                >الصق</button>
                                <button
                                    type="button"
                                    x-show="url"
                                    x-cloak
                                    @click="clear()"
                                    class="shrink-0 rounded-lg p-1.5 text-mist-500 transition hover:bg-white/5 hover:text-mist-200"
                                    aria-label="امسح"
                                >
                                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M18 6 6 18M6 6l12 12" /></svg>
                                </button>
                            </div>

                            <button
                                type="submit"
                                class="btn-primary flex h-12 items-center justify-center gap-2 rounded-[18px] px-7 text-[15px]"
                                :disabled="busy || !url.trim()"
                            >
                                <svg x-show="state === 'probing'" x-cloak class="h-4 w-4 animate-spin" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M21 12a9 9 0 1 1-6.22-8.56" stroke-linecap="round" /></svg>
                                <span x-text="state === 'probing' ? 'بيدوّر…' : 'سنّ'">سنّ</span>
                            </button>
                        </div>
                    </div>
                </form>

                <div class="mt-4 flex flex-wrap items-center justify-center gap-x-3 gap-y-1.5 text-[11.5px] text-mist-600">
                    <span>مفيش تسجيل</span>
                    <span class="h-1 w-1 rounded-full bg-mist-600/60"></span>
                    <span>مفيش إعلانات</span>
                    <span class="h-1 w-1 rounded-full bg-mist-600/60"></span>
                    <span>الملفات بتتحذف بعد {{ config('sannara.retention_minutes') }} دقيقة</span>
                </div>

                <div class="mt-7 flex flex-wrap items-center justify-center gap-1.5 sm:gap-2">
                    <span class="me-1 text-[11px] font-medium uppercase tracking-[0.18em] text-mist-600">يدعم</span>
                    <span class="site-chip"><x-brand-icon name="youtube" class="h-3.5 w-3.5 text-[#ff4d4d]" />YouTube</span>
                    <span class="site-chip"><x-brand-icon name="facebook" class="h-3.5 w-3.5 text-[#4d8bff]" />Facebook</span>
                    <span class="site-chip"><x-brand-icon name="tiktok" class="h-3.5 w-3.5" />TikTok</span>
                    <span class="site-chip"><x-brand-icon name="instagram" class="h-3.5 w-3.5 text-[#ff5d94]" />Instagram</span>
                    <span class="site-chip"><x-brand-icon name="x" class="h-3.5 w-3.5" />X</span>
                    <span class="site-chip"><x-brand-icon name="soundcloud" class="h-3.5 w-3.5 text-[#ff7733]" />SoundCloud</span>
                    <span class="site-chip"><x-brand-icon name="vimeo" class="h-3.5 w-3.5 text-[#4fc3e8]" />Vimeo</span>
                    <span class="site-chip border-dashed text-mist-500">+{{ config('sannara.supported_sites_label') }} موقع</span>
                </div>

                <div x-show="error" x-cloak class="mt-6 w-full">
                    <div class="flex items-start gap-3 rounded-2xl border border-red-400/20 bg-red-500/[0.07] px-4 py-3.5 text-[13px] text-red-200">
                        <svg class="mt-0.5 h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><circle cx="12" cy="12" r="9" /><path d="M12 8v4.5M12 16h.01" /></svg>
                        <span x-text="error"></span>
                    </div>
                </div>

                {{-- نتيجة الفحص --}}
                <div x-show="state !== 'idle'" x-cloak class="mt-8 w-full">
                    <div x-show="error" class="flex items-start gap-3 rounded-2xl border border-red-400/20 bg-red-500/[0.07] px-4 py-3.5 text-[13px] text-red-200">
                        <svg class="mt-0.5 h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><circle cx="12" cy="12" r="9" /><path d="M12 8v4.5M12 16h.01" /></svg>
                        <span x-text="error"></span>
                    </div>

                    <div x-show="media" x-cloak class="surface overflow-hidden rounded-[26px]">
                        <div class="flex flex-col gap-4 p-4 sm:flex-row sm:p-5">
                            <div class="thumb-frame relative aspect-video w-full shrink-0 overflow-hidden rounded-2xl bg-ink-800 sm:w-[228px]">
                                <img :src="media?.thumbnail" alt="" class="h-full w-full object-cover">
                                <span class="absolute bottom-2 end-2 rounded-md bg-black/75 px-1.5 py-0.5 text-[11px] font-medium tabular-nums text-white/90" x-text="media?.duration_label"></span>
                            </div>
                            <div class="min-w-0 flex-1 sm:py-1">
                                <div class="flex items-center gap-2 text-[11px] font-medium text-mist-500">
                                    <span class="rounded-md border border-white/10 bg-white/[0.04] px-1.5 py-0.5" x-text="media?.extractor"></span>
                                    <span>تم الفحص</span>
                                </div>
                                <h2 class="mt-2 line-clamp-2 text-[16px] font-semibold leading-snug text-mist-50" x-text="media?.title"></h2>
                                <p class="mt-1.5 truncate text-[13px] text-mist-500" x-text="media?.uploader"></p>
                            </div>
                        </div>

                        <div class="border-t border-white/[0.07] p-4 sm:p-5">
                            <div x-show="videoFormats.length" class="flex items-baseline justify-between">
                                <h3 class="text-[13px] font-semibold text-mist-200">فيديو · MP4</h3>
                                <span class="text-[11px] text-mist-600">اختار الجودة</span>
                            </div>
                            <div x-show="videoFormats.length" class="mt-2.5 grid grid-cols-2 gap-2 sm:grid-cols-4">
                                <template x-for="f in videoFormats" :key="f.id">
                                    <button type="button" @click="start(f)" class="quality-tile text-start" :disabled="busy">
                                        <span class="text-[15px] font-semibold text-mist-50" x-text="f.label"></span>
                                        <span dir="ltr" class="text-[11px] text-mist-500" x-text="f.filesize_label || f.note || f.ext.toUpperCase()"></span>
                                    </button>
                                </template>
                            </div>

                            <div class="mt-4 flex items-baseline justify-between">
                                <h3 class="text-[13px] font-semibold text-mist-200">صوت · MP3</h3>
                                <span class="text-[11px] text-mist-600">من غير فيديو</span>
                            </div>
                            <button type="button" @click="start(audioFormat)" class="quality-tile mt-2.5 w-full flex-row items-center justify-between" x-show="audioFormat" :disabled="busy">
                                <span class="flex items-center gap-2.5">
                                    <svg class="h-4 w-4 text-brass-300" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><path d="M9 18V6l10-2v12" /><circle cx="6.5" cy="18" r="2.5" /><circle cx="16.5" cy="16" r="2.5" /></svg>
                                    <span class="text-[14px] font-semibold text-mist-50">MP3 · 192kbps</span>
                                </span>
                                <span dir="ltr" class="text-[11px] text-mist-500" x-text="audioFormat?.filesize_label || 'صوت فقط'"></span>
                            </button>
                        </div>
                    </div>

                    <div x-show="state === 'downloading'" class="surface mt-3 rounded-[26px] p-5">
                        <div class="flex items-center justify-between gap-3">
                            <div class="min-w-0">
                                <p class="text-[13px] font-semibold text-mist-100">بيتنزّل…</p>
                                <p class="mt-1 truncate text-[12px] text-mist-500" x-text="job?.title || media?.title"></p>
                            </div>
                            <span class="shrink-0 text-[19px] font-semibold tabular-nums text-brass-300" x-text="(job?.progress ?? 0) + '%'"></span>
                        </div>
                        <div class="track mt-4 h-2 rounded-full">
                            <div class="track-fill h-full rounded-full" :style="`width: ${job?.progress ?? 0}%`"></div>
                        </div>
                        <div class="mt-3 flex items-center justify-between gap-3 text-[11.5px] text-mist-500">
                            <span dir="ltr" class="tabular-nums" x-text="job?.speed_label || 'بنجهّز الملف…'"></span>
                            <div class="flex items-center gap-3">
                                <span dir="ltr" class="tabular-nums" x-text="job?.eta_label"></span>
                                <button type="button" @click="cancel()" class="btn-ghost rounded-lg px-2.5 py-1 text-[11.5px]">إلغاء</button>
                            </div>
                        </div>
                    </div>

                    <div x-show="state === 'done'" class="surface mt-3 overflow-hidden rounded-[26px]">
                        <div class="flex items-center gap-3 border-b border-white/[0.07] p-4">
                            <span class="grid h-10 w-10 shrink-0 place-items-center rounded-xl border border-teal-400/25 bg-teal-400/10 text-teal-400">
                                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m5 13 4 4L19 7" /></svg>
                            </span>
                            <div class="min-w-0">
                                <p class="text-[13px] font-semibold text-mist-50">الملف جاهز</p>
                                <p dir="ltr" class="mt-0.5 truncate text-start text-[12px] text-mist-500" x-text="job?.filename"></p>
                            </div>
                        </div>
                        <div class="flex flex-col gap-3 p-4 sm:flex-row sm:items-center sm:justify-between">
                            <p class="text-[11.5px] leading-relaxed text-mist-500">
                                بيتحذف من السيرفر تلقائيًا بعد <span class="text-mist-300" x-text="job?.expires_label"></span> — نزّله دلوقتي.
                            </p>
                            <a :href="job?.download_url" class="btn-primary flex h-11 shrink-0 items-center justify-center gap-2 rounded-2xl px-5 text-[14px]">
                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3v12m0 0 4-4m-4 4-4-4" /><path d="M4 17v2a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-2" /></svg>
                                نزّل الملف
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <section id="how" class="mt-16 scroll-mt-20 sm:mt-20">
                <div class="flex items-center gap-3">
                    <h2 class="text-[12px] font-semibold uppercase tracking-[0.16em] text-mist-500">إزاي بيشتغل</h2>
                    <span class="h-px flex-1 bg-white/[0.07]"></span>
                </div>
                <ol class="mt-5 grid gap-3 sm:grid-cols-3">
                    <li class="surface rounded-2xl p-4">
                        <span class="text-[11px] font-semibold text-brass-300">٠١</span>
                        <h3 class="mt-1.5 text-[14px] font-semibold text-mist-50">الصق اللينك</h3>
                        <p class="mt-1.5 text-[12.5px] leading-relaxed text-mist-500">من يوتيوب أو فيسبوك أو تيك توك أو أي موقع بيدعمه yt-dlp.</p>
                    </li>
                    <li class="surface rounded-2xl p-4">
                        <span class="text-[11px] font-semibold text-brass-300">٠٢</span>
                        <h3 class="mt-1.5 text-[14px] font-semibold text-mist-50">اختار الجودة</h3>
                        <p class="mt-1.5 text-[12.5px] leading-relaxed text-mist-500">MP4 لحد 1080p، أو صوت MP3 لو عايز الأغنية بس.</p>
                    </li>
                    <li class="surface rounded-2xl p-4">
                        <span class="text-[11px] font-semibold text-brass-300">٠٣</span>
                        <h3 class="mt-1.5 text-[14px] font-semibold text-mist-50">نزّل وامشي</h3>
                        <p class="mt-1.5 text-[12.5px] leading-relaxed text-mist-500">بتشوف النسبة والسرعة لحظة بلحظة، والملف بيتحذف من عندنا بعدها.</p>
                    </li>
                </ol>
            </section>

            <section id="selfhost" class="mt-12 scroll-mt-20 sm:mt-14">
                <div class="surface overflow-hidden rounded-[26px]">
                    <div class="flex flex-col gap-6 p-6 sm:flex-row sm:items-center sm:p-7">
                        <div class="flex-1">
                            <span class="inline-flex items-center gap-1.5 rounded-full border border-teal-400/20 bg-teal-400/[0.07] px-2.5 py-1 text-[11px] font-medium text-teal-400">
                                <svg class="h-3 w-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><path d="M20 6 9 17l-5-5" /></svg>
                                MIT License
                            </span>
                            <h2 class="mt-3 text-[19px] font-bold text-mist-50">شغّله على سيرفرك في دقيقة</h2>
                            <p class="mt-2 max-w-md text-[13px] leading-relaxed text-mist-400">
                                مش محتاج تسجّل عندنا ولا تعتمد على حد. المشروع كله لارافيل + yt-dlp، وبـdocker compose بيقوم بأمر واحد.
                            </p>
                        </div>
                        <div x-data="{ copied: false }" class="w-full sm:w-[330px]">
                            <div class="code-card overflow-hidden rounded-xl">
                                <div class="flex items-center justify-between border-b border-white/[0.06] px-3 py-2">
                                    <span class="font-mono text-[10.5px] uppercase tracking-wider text-mist-600">terminal</span>
                                    <button type="button" @click="navigator.clipboard.writeText($refs.cmd.innerText); copied = true; setTimeout(() => copied = false, 1600)"
                                        class="rounded-md px-1.5 py-0.5 text-[10.5px] text-mist-500 transition hover:bg-white/5 hover:text-mist-200">
                                        <span x-text="copied ? 'اتنسخ' : 'انسخ'">انسخ</span>
                                    </button>
                                </div>
                                <pre x-ref="cmd" dir="ltr" class="overflow-x-auto p-3 font-mono text-[11.5px] leading-[1.9] text-mist-300"><span class="text-mist-600">$</span> git clone https://github.com/USERNAME/sannara.git
<span class="text-mist-600">$</span> cd sannara && docker compose up -d</pre>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </main>

        <footer class="border-t border-white/[0.06]">
            <div class="mx-auto flex w-full max-w-6xl flex-col gap-4 px-5 py-8 text-[12px] text-mist-600 sm:flex-row sm:items-center sm:justify-between sm:px-8">
                <p class="max-w-xl leading-relaxed">
                    سنّارة مش بيستضيف محتوى ومش بيعرضه. حمّل بس اللي عندك حق تحمّله، واحترم حقوق أصحاب المحتوى وشروط المواقع.
                </p>
                <div class="flex items-center gap-4">
                    <a href="https://github.com/USERNAME/sannara" class="transition hover:text-mist-300">GitHub</a>
                    <a href="https://github.com/USERNAME/sannara/blob/main/LICENSE" class="transition hover:text-mist-300">MIT</a>
                    <span class="text-mist-600/70">Laravel + yt-dlp</span>
                </div>
            </div>
        </footer>
    </div>
</x-layouts.app>
