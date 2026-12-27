@extends('layouts.admin')

@section('title', 'Audit log')

@section('content')
    <div class="admin-page-heading"><div><h1>Audit log</h1><p>Review administrative and membership activity.</p></div></div>
    <section class="admin-card p-3 mb-4">
        <form class="row g-3 align-items-end" method="GET" action="{{ route('admin.audit.index') }}">
            <div class="col-md-3"><label class="form-label admin-label" for="action">Action</label><input class="form-control" id="action" name="action" value="{{ request('action') }}" placeholder="e.g. membership_application"></div>
            <div class="col-md-3">
                <label class="form-label admin-label" for="actor_id">Administrator</label>
                <select class="form-select" id="actor_id" name="actor_id">
                    <option value="">All actors</option>
                    @foreach ($actors as $actor)
                        <option value="{{ $actor->id }}" @selected((string) request('actor_id') === (string) $actor->id)>{{ $actor->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2"><label class="form-label admin-label" for="date_from">From</label><input class="form-control" id="date_from" name="date_from" type="date" value="{{ request('date_from') }}"></div>
            <div class="col-md-2"><label class="form-label admin-label" for="date_to">To</label><input class="form-control" id="date_to" name="date_to" type="date" value="{{ request('date_to') }}"></div>
            <div class="col-md-2 d-flex gap-2"><button class="btn admin-primary" type="submit">Filter</button><a class="btn admin-secondary" href="{{ route('admin.audit.index') }}">Clear</a></div>
        </form>
    </section>
    <section class="admin-card overflow-hidden">
        @if ($logs->isNotEmpty())
            <div class="table-responsive">
                <table class="table admin-table">
                    <thead><tr><th>Time</th><th>Activity</th><th>Administrator</th><th>Record</th><th>Changes</th><th>IP address</th></tr></thead>
                    <tbody>
                    @foreach ($logs as $log)
                        <tr>
                            <td>{{ $log->created_at->format('j M Y, g:i A') }}</td>
                            <td>{{ $log->description ?: str_replace('.', ' ', $log->action) }}<small class="d-block text-secondary">{{ $log->action }}</small></td>
                            <td>{{ $log->actor?->name ?? 'System or public visitor' }}</td>
                            <td>{{ $log->auditable_type ? class_basename($log->auditable_type).' #'.$log->auditable_id : '—' }}</td>
                            <td>
                                @if (! empty($log->old_values) || ! empty($log->new_values) || ! empty($log->context))
                                    <details>
                                        <summary class="small" style="cursor: pointer;">Inspect</summary>
                                        @if (! empty($log->old_values))<div class="small mt-1"><strong>Before:</strong> <code>{{ json_encode($log->old_values, JSON_UNESCAPED_SLASHES) }}</code></div>@endif
                                        @if (! empty($log->new_values))<div class="small mt-1"><strong>After:</strong> <code>{{ json_encode($log->new_values, JSON_UNESCAPED_SLASHES) }}</code></div>@endif
                                        @if (! empty($log->context))<div class="small mt-1"><strong>Context:</strong> <code>{{ json_encode($log->context, JSON_UNESCAPED_SLASHES) }}</code></div>@endif
                                    </details>
                                @else
                                    <span class="text-secondary">—</span>
                                @endif
                            </td>
                            <td>{{ $log->ip_address ?? '—' }}</td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
            <div class="p-3">{{ $logs->links() }}</div>
        @else
            <div class="admin-empty">No audit entries match this filter.</div>
        @endif
    </section>
@endsection
