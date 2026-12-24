<?php

namespace App\Http\Controllers;

use App\Downloads\DownloadRepository;
use App\Downloads\DownloadState;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

final class DownloadFileController extends Controller
{
    public function __invoke(string $download, DownloadRepository $downloads): StreamedResponse
    {
        $state = $downloads->find($download);

        abort_unless($state instanceof DownloadState && $state->status === 'finished' && $state->path !== null, 404);

        $disk = Storage::disk(config('sannara.disk'));

        abort_unless($disk->exists($state->path), 410, 'الملف انتهت صلاحيته واتحذف.');

        return $disk->download($state->path, $state->filename ?? basename($state->path));
    }
}
