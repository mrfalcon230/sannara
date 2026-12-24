<?php

namespace App\Http\Controllers;

use App\Downloads\DownloadRepository;
use App\Downloads\DownloadState;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

final class DownloadFileController extends Controller
{
    public function __invoke(Request $request, string $download, DownloadRepository $downloads): StreamedResponse
    {
        $state = $downloads->find($download);

        abort_unless($state instanceof DownloadState && $state->status === 'finished' && $state->path !== null, 404);

        // A signed link is not enough: it has to belong to the person holding it.
        abort_unless(
            $state->userId !== null
            && $request->user() !== null
            && $state->userId === $request->user()->id
            && (int) $request->query('user') === $request->user()->id,
            403,
        );

        $disk = Storage::disk(config('sannara.disk'));

        abort_unless($disk->exists($state->path), 410, 'الملف انتهى وقته واتحذف.');

        return $disk->download($state->path, $state->filename ?? basename($state->path));
    }
}
