import Alpine from 'alpinejs';

const POLL_INTERVAL = 900;

Alpine.data('sannara', () => ({
    url: '',
    state: 'idle',
    error: '',
    authRequired: false,
    upgradeUrl: null,
    media: null,
    formats: [],
    job: null,
    timer: null,

    get busy() {
        return this.state === 'probing' || this.state === 'downloading';
    },

    get videoFormats() {
        return this.formats.filter((format) => format.kind === 'video');
    },

    get audioFormat() {
        return this.formats.find((format) => format.kind === 'audio') ?? null;
    },

    onInput() {
        this.error = '';
        if (this.state === 'ready' || this.state === 'probing') {
            this.state = 'idle';
            this.media = null;
            this.formats = [];
        }
    },

    clear() {
        this.url = '';
        this.reset();
    },

    reset() {
        this.stopPolling();
        this.state = 'idle';
        this.error = '';
        this.media = null;
        this.formats = [];
        this.job = null;
    },

    async paste() {
        try {
            const text = await navigator.clipboard.readText();
            if (text) {
                this.url = text.trim();
                await this.probe();
            }
        } catch {
            this.error = 'المتصفح منع القراءة من الحافظة. الصق اللينك يدويًا.';
        }
    },

    init() {
        const params = new URLSearchParams(window.location.search);
        const linked = params.get('url');

        if (!linked) {
            return;
        }

        this.url = linked;
        this.probe().then(() => {
            if (params.get('start') === '1' && this.formats.length > 0) {
                const wanted = params.get('format');

                this.start(this.formats.find((format) => format.id === wanted) ?? this.formats[0]);
            }
        });
    },

    async probe() {
        const url = this.url.trim();

        if (!url) {
            return;
        }

        this.stopPolling();
        this.error = '';
        this.authRequired = false;
        this.upgradeUrl = null;
        this.media = null;
        this.formats = [];
        this.job = null;
        this.state = 'probing';

        try {
            const response = await fetch('/api/probe', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', Accept: 'application/json' },
                body: JSON.stringify({ url }),
            });

            const payload = await response.json();

            if (!response.ok) {
                throw new Error(payload.message || 'مش قادر أقرا اللينك ده.');
            }

            this.media = payload.media;
            this.formats = payload.formats;
            this.state = 'ready';
        } catch (exception) {
            this.state = 'idle';
            this.error = exception.message || 'حصلت مشكلة في الشبكة. جرّب تاني.';
        }
    },

    async start(format) {
        if (!format || this.busy) {
            return;
        }

        this.error = '';
        this.state = 'downloading';
        this.job = { progress: 0, title: this.media?.title };

        try {
            const response = await fetch('/api/downloads', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', Accept: 'application/json' },
                body: JSON.stringify({ url: this.url.trim(), format: format.id }),
            });

            const payload = await response.json();

            if (response.status === 401) {
                this.state = 'ready';
                this.job = null;
                this.authRequired = true;
                this.error = 'سجّل دخولك الأول عشان تبدأ التنزيل.';
                return;
            }

            if (!response.ok) {
                this.upgradeUrl = payload.upgrade ?? null;
                throw new Error(payload.message || 'مش قادر أبدأ التنزيل.');
            }

            this.job = payload.download;
            this.poll();
        } catch (exception) {
            this.state = 'ready';
            this.job = null;
            this.error = exception.message || 'حصلت مشكلة في الشبكة. جرّب تاني.';
        }
    },

    poll() {
        this.stopPolling();
        this.timer = setTimeout(() => this.refresh(), POLL_INTERVAL);
    },

    stopPolling() {
        if (this.timer) {
            clearTimeout(this.timer);
            this.timer = null;
        }
    },

    async refresh() {
        if (!this.job?.id) {
            return;
        }

        try {
            const response = await fetch(`/api/downloads/${this.job.id}`, {
                headers: { Accept: 'application/json' },
            });

            if (response.status === 404) {
                throw new Error('الملف انتهت صلاحيته. ابدأ من جديد.');
            }

            const payload = await response.json();

            if (!response.ok) {
                throw new Error(payload.message || 'مش قادر أتابع التنزيل.');
            }

            this.job = payload.download;

            if (this.job.status === 'finished') {
                this.state = 'done';
                return;
            }

            if (this.job.status === 'failed') {
                this.state = 'ready';
                this.error = this.job.error || 'التنزيل فشل. جرّب جودة تانية.';
                return;
            }

            if (this.job.status === 'canceled') {
                this.state = 'ready';
                return;
            }

            this.poll();
        } catch (exception) {
            this.stopPolling();
            this.state = 'ready';
            this.error = exception.message || 'انقطع الاتصال. جرّب تاني.';
        }
    },

    async cancel() {
        if (!this.job?.id) {
            return;
        }

        this.stopPolling();

        try {
            await fetch(`/api/downloads/${this.job.id}`, {
                method: 'DELETE',
                headers: { Accept: 'application/json' },
            });
        } finally {
            this.state = 'ready';
            this.job = null;
        }
    },
}));

window.Alpine = Alpine;
Alpine.start();

/*
 * Ads: nothing is loaded until a reserved slot gets close to the viewport, and
 * the Google script is created here — never in the document head.
 */
function bootAdSlots() {
    const slots = Array.from(document.querySelectorAll('.ad-slot'));

    if (slots.length === 0) {
        return;
    }

    let scriptRequested = false;

    const loadLibrary = () => {
        if (scriptRequested) {
            return;
        }

        scriptRequested = true;

        const client = slots[0].dataset.adClient;
        const script = document.createElement('script');
        script.async = true;
        script.crossOrigin = 'anonymous';
        script.src = `https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=${encodeURIComponent(client)}`;
        document.head.appendChild(script);
    };

    const fill = (slot) => {
        if (slot.dataset.filled === '1') {
            return;
        }

        slot.dataset.filled = '1';

        const unit = document.createElement('ins');
        unit.className = 'adsbygoogle';
        unit.style.display = 'block';
        unit.style.width = '100%';
        unit.style.height = `${slot.dataset.adHeight}px`;
        unit.dataset.adClient = slot.dataset.adClient;
        unit.dataset.adSlot = slot.dataset.adSlot;
        unit.dataset.adFormat = 'horizontal';
        unit.dataset.fullWidthResponsive = 'true';

        slot.appendChild(unit);
        (window.adsbygoogle = window.adsbygoogle || []).push({});
    };

    if (!('IntersectionObserver' in window)) {
        loadLibrary();
        slots.forEach(fill);

        return;
    }

    const observer = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            if (!entry.isIntersecting) {
                return;
            }

            loadLibrary();
            fill(entry.target);
            observer.unobserve(entry.target);
        });
    }, { rootMargin: '200px 0px' });

    slots.forEach((slot) => observer.observe(slot));
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', bootAdSlots);
} else {
    bootAdSlots();
}
