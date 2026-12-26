<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AuditLogController extends Controller
{
    public function index(Request $request): View
    {
        $this->authorize('audit.view');
        $logs = AuditLog::query()->with('actor:id,name,email')
            ->when($request->filled('action'), fn (Builder $query): Builder => $query->where('action', 'like', '%'.trim((string) $request->query('action')).'%'))
            ->latest('created_at')->paginate(30)->withQueryString();

        return view('admin.audit.index', compact('logs'));
    }
}
