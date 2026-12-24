<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Download;
use App\Models\Subscription;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Carbon;

final class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $since = Carbon::now()->subDays(14);

        $total = Download::query()->where('created_at', '>=', $since)->count();
        $failed = Download::query()->where('created_at', '>=', $since)->where('status', 'failed')->count();

        $counts = Download::query()
            ->where('created_at', '>=', $since)
            ->selectRaw('date(created_at) as day, count(*) as total')
            ->groupBy('day')
            ->pluck('total', 'day');

        // every day in the window, zeros included, so the chart keeps its shape
        $series = collect(range(13, 0))->map(function (int $daysAgo) use ($counts) {
            $date = Carbon::now()->subDays($daysAgo);

            return [
                'date' => $date->toDateString(),
                'label' => $date->format('d/m'),
                'value' => (int) ($counts[$date->toDateString()] ?? 0),
            ];
        })->all();

        $topHosts = Download::query()
            ->where('created_at', '>=', $since)
            ->get(['url'])
            ->map(fn (Download $download) => parse_url($download->url, PHP_URL_HOST))
            ->filter()
            ->countBy()
            ->sortDesc()
            ->take(6);

        $averageSeconds = Download::query()
            ->where('created_at', '>=', $since)
            ->where('status', 'finished')
            ->whereNotNull('updated_at')
            ->get(['created_at', 'updated_at'])
            ->avg(fn (Download $download) => $download->created_at->diffInSeconds($download->updated_at));

        return view('admin.dashboard', [
            'stats' => [
                'downloads_today' => Download::query()->where('created_at', '>=', Carbon::now()->startOfDay())->count(),
                'downloads_window' => $total,
                'failed_rate' => $total > 0 ? round($failed / $total * 100, 1) : 0.0,
                'users' => User::query()->count(),
                'paid_users' => User::query()->where('plan', '!=', 'free')->count(),
                'active_subs' => Subscription::query()->where('status', 'active')->count(),
                'running' => Download::query()->whereIn('status', ['queued', 'downloading'])->count(),
                'avg_seconds' => (int) round((float) $averageSeconds),
            ],
            'series' => $series,
            'seriesMax' => max(1, collect($series)->max('value')),
            'seriesTotal' => collect($series)->sum('value'),
            'topHosts' => $topHosts,
            'recent' => Download::query()->with('user')->latest()->take(8)->get(),
        ]);
    }
}
