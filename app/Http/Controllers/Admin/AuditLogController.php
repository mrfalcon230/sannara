<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use Illuminate\Contracts\View\View;

final class AuditLogController extends Controller
{
    public function __invoke(): View
    {
        return view('admin.audit', [
            'logs' => AuditLog::query()->with('actor')->latest('id')->paginate(40),
        ]);
    }
}
