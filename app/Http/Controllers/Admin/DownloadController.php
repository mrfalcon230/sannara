<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Download;
use App\Downloads\DownloadRepository;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;

final class DownloadController extends Controller
{
    public function index(Request $request): View
    {
        $status = (string) $request->query('status', '');

        return view('admin.downloads', [
            'downloads' => Download::query()
                ->with('user')
                ->when($status !== '', fn ($query) => $query->where('status', $status))
                ->latest()
                ->paginate(25)
                ->withQueryString(),
            'status' => $status,
        ]);
    }

    public function cancel(Request $request, string $download, DownloadRepository $downloads): RedirectResponse
    {
        $downloads->requestCancel($download);
        $downloads->put(($downloads->find($download))->with(['status' => 'canceled', 'speed' => null, 'eta' => null]));

        AuditLog::query()->create([
            'actor_id' => $request->user()->id,
            'action' => 'download.canceled',
            'subject_type' => Download::class,
            'subject_id' => $download,
            'ip' => $request->ip(),
            'created_at' => Carbon::now(),
        ]);

        return back()->with('status', 'التنزيل اتلغى.');
    }

    public function destroy(Request $request, Download $download): RedirectResponse
    {
        if ($download->path !== null) {
            Storage::disk(config('sannara.disk'))->delete($download->path);
        }

        AuditLog::query()->create([
            'actor_id' => $request->user()->id,
            'action' => 'download.deleted',
            'subject_type' => Download::class,
            'subject_id' => $download->id,
            'old_value' => json_encode(['url' => $download->url]),
            'ip' => $request->ip(),
            'created_at' => Carbon::now(),
        ]);

        $download->delete();

        return back()->with('status', 'التنزيل اتحذف.');
    }
}
