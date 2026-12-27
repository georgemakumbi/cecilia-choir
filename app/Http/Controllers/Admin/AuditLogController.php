<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AuditLogController extends Controller
{
    public function index(Request $request): View
    {
        $this->authorize('audit.view');

        $action = trim((string) $request->query('action', ''));
        $actorId = $request->query('actor_id');
        $dateFrom = (string) $request->query('date_from', '');
        $dateTo = (string) $request->query('date_to', '');

        $logs = AuditLog::query()
            ->with('actor:id,name,email')
            ->when($action !== '', fn (Builder $query): Builder => $query->where('action', 'like', '%'.$action.'%'))
            ->when(filled($actorId) && is_numeric($actorId), fn (Builder $query): Builder => $query->where('actor_id', (int) $actorId))
            ->when($dateFrom !== '' && strtotime($dateFrom) !== false, fn (Builder $query): Builder => $query->whereDate('created_at', '>=', $dateFrom))
            ->when($dateTo !== '' && strtotime($dateTo) !== false, fn (Builder $query): Builder => $query->whereDate('created_at', '<=', $dateTo))
            ->latest('created_at')
            ->latest('id')
            ->paginate(30)
            ->withQueryString();

        return view('admin.audit.index', [
            'logs' => $logs,
            'actors' => User::query()->orderBy('name')->get(['id', 'name']),
        ]);
    }
}
