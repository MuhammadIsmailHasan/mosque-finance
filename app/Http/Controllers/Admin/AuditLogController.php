<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AuditLogController extends Controller
{
    public function __invoke(Request $request): View
    {
        $action = array_key_exists((string) $request->query('aksi'), AuditLog::ACTIONS) ? $request->query('aksi') : null;
        $from = $request->date('dari');
        $to = $request->date('sampai');

        $logs = AuditLog::query()
            ->with('user:id,name')
            ->when($action, fn ($query) => $query->where('action', $action))
            ->when($from, fn ($query) => $query->where('created_at', '>=', $from->startOfDay()))
            ->when($to, fn ($query) => $query->where('created_at', '<=', $to->endOfDay()))
            ->orderByDesc('id')
            ->paginate(25)
            ->withQueryString();

        return view('admin.audit.index', [
            'logs' => $logs,
            'filters' => [
                'aksi' => $action,
                'dari' => $from?->toDateString(),
                'sampai' => $to?->toDateString(),
            ],
        ]);
    }
}
