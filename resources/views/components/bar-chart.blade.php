@props(['series' => [], 'max' => 1, 'total' => 0])

@if ($total === 0)
    <div class="mt-6 flex h-[132px] flex-col items-center justify-center rounded-xl border border-dashed border-white/[0.08] text-center">
        <p class="text-[12px] text-mist-500">مفيش تنزيلات في آخر ١٤ يوم</p>
        <p class="mt-1 text-[10.5px] text-mist-600">أول ما يبدأ حد ينزّل، الرسم هيظهر هنا.</p>
    </div>
@else
    @php
        $width = 520;
        $height = 132;
        $paddingBottom = 20;
        $chartHeight = $height - $paddingBottom - 6;
        $step = $width / max(1, count($series));
        $barWidth = min(18, $step * 0.55);
    @endphp

    <svg viewBox="0 0 {{ $width }} {{ $height }}" class="mt-4 w-full" role="img" aria-label="التنزيلات اليومية في آخر ١٤ يوم">
        @foreach ([0, 0.5, 1] as $line)
            @php($y = 6 + $chartHeight - ($chartHeight * $line))
            <line x1="0" y1="{{ $y }}" x2="{{ $width }}" y2="{{ $y }}" stroke="rgba(255,255,255,0.07)" stroke-width="1" />
            <text x="{{ $width - 2 }}" y="{{ $y - 3 }}" text-anchor="end" font-size="8" fill="rgba(154,164,182,0.7)">{{ (int) round($max * $line) }}</text>
        @endforeach

        @foreach ($series as $index => $point)
            @php($barHeight = $point['value'] === 0 ? 2 : max(3, round($point['value'] / $max * $chartHeight)))
            @php($x = $index * $step + ($step - $barWidth) / 2)
            @php($y = 6 + $chartHeight - $barHeight)
            <rect x="{{ $x }}" y="{{ $y }}" width="{{ $barWidth }}" height="{{ $barHeight }}" rx="3"
                  fill="{{ $point['value'] === 0 ? 'rgba(255,255,255,0.08)' : 'url(#barGradient)' }}">
                <title>{{ $point['label'] }} — {{ $point['value'] }} تنزيل</title>
            </rect>
            @if ($index % 3 === 0 || $index === count($series) - 1)
                <text x="{{ $x + $barWidth / 2 }}" y="{{ $height - 4 }}" text-anchor="middle" font-size="8" fill="rgba(154,164,182,0.65)">{{ $point['label'] }}</text>
            @endif
        @endforeach

        <defs>
            <linearGradient id="barGradient" x1="0" y1="0" x2="0" y2="1">
                <stop offset="0%" stop-color="#ffe6a3" />
                <stop offset="100%" stop-color="#f0be4a" />
            </linearGradient>
        </defs>
    </svg>
@endif
