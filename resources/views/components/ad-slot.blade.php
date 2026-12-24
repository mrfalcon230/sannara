@props(['name' => null, 'height' => 96])

@php
    $settings = app(\App\Settings\Settings::class);
    $enabled = $settings->bool('sannara.ads.enabled');
    $client = (string) ($settings->get('sannara.ads.client') ?? '');
    $slot = (string) ($settings->get('sannara.ads.slots.'.$name) ?? '');
@endphp

{{-- Nothing at all is rendered while ads are off: no markup, no request. --}}
@if ($enabled && $client !== '' && $slot !== '')
    <div class="w-full" aria-hidden="false">
        <div class="mb-1 text-center text-[10px] uppercase tracking-[0.16em] text-mist-600/70">إعلان</div>
        <div
            class="ad-slot grid w-full place-items-center overflow-hidden rounded-xl border border-white/[0.06] bg-white/[0.015]"
            style="height: {{ (int) $height }}px"
            data-ad-client="{{ $client }}"
            data-ad-slot="{{ $slot }}"
            data-ad-height="{{ (int) $height }}"
        ></div>
    </div>
@endif
