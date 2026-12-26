@extends('layouts.admin')

@section('title', 'Audit log')

@section('content')
    <div class="admin-page-heading"><div><h1>Audit log</h1><p>Review administrative and membership activity.</p></div></div>
    <section class="admin-card p-3 mb-4"><form class="row g-3 align-items-end" method="GET" action="{{ route('admin.audit.index') }}"><div class="col-md-8"><label class="form-label admin-label" for="action">Filter by action</label><input class="form-control" id="action" name="action" value="{{ request('action') }}" placeholder="For example, membership_application"></div><div class="col-md-4 d-flex gap-2"><button class="btn admin-primary">Filter</button><a class="btn admin-secondary" href="{{ route('admin.audit.index') }}">Clear</a></div></form></section>
    <section class="admin-card overflow-hidden">@if ($logs->isNotEmpty())<div class="table-responsive"><table class="table admin-table"><thead><tr><th>Time</th><th>Activity</th><th>Administrator</th><th>Record</th><th>IP address</th></tr></thead><tbody>@foreach ($logs as $log)<tr><td>{{ $log->created_at->format('j M Y, g:i A') }}</td><td>{{ $log->description ?: str_replace('.', ' ', $log->action) }}<small class="d-block text-secondary">{{ $log->action }}</small></td><td>{{ $log->actor?->name ?? 'System or public visitor' }}</td><td>{{ $log->auditable_type ? class_basename($log->auditable_type).' #'.$log->auditable_id : '—' }}</td><td>{{ $log->ip_address ?? '—' }}</td></tr>@endforeach</tbody></table></div><div class="p-3">{{ $logs->links() }}</div>@else<div class="admin-empty">No audit entries match this filter.</div>@endif</section>
@endsection
