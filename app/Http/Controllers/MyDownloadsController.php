<?php

namespace App\Http\Controllers;

use App\Downloads\DownloadPresenter;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

final class MyDownloadsController extends Controller
{
    public function __invoke(Request $request): View
    {
        $downloads = $request->user()
            ->downloads()
            ->latest()
            ->paginate(20);

        return view('downloads.index', [
            'downloads' => $downloads,
            'items' => $downloads->getCollection()->map(
                fn ($download) => DownloadPresenter::toArray(
                    \App\Downloads\DownloadState::fromModel($download)
                ) + ['created_at' => $download->created_at]
            ),
        ]);
    }
}
