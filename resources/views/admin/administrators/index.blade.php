@extends('layouts.admin')

@section('title', 'Administrators')

@section('content')
    <div class="admin-page-heading">
        <div>
            <h1>Administrators</h1>
            <p>Manage administrator accounts, assigned roles, and account access.</p>
        </div>
        <a class="btn admin-primary" href="{{ route('admin.administrators.create') }}">Add administrator</a>
    </div>

    <section class="admin-card p-3 p-lg-4 mb-4" aria-label="Filter administrators">
        <form class="row g-3 align-items-end" method="GET" action="{{ route('admin.administrators.index') }}">
            <div class="col-md-5"><label class="form-label admin-label" for="search">Search</label><input class="form-control" id="search" name="search" value="{{ $search }}" placeholder="Name or email"></div>
            <div class="col-md-4"><label class="form-label admin-label" for="status">Account status</label><select class="form-select" id="status" name="status"><option value="">All accounts</option><option value="active" @selected($selectedStatus === 'active')>Active</option><option value="inactive" @selected($selectedStatus === 'inactive')>Inactive</option></select></div>
            <div class="col-md-3 d-flex gap-2"><button class="btn admin-primary" type="submit">Filter</button><a class="btn admin-secondary" href="{{ route('admin.administrators.index') }}">Clear</a></div>
        </form>
    </section>

    <section class="admin-card overflow-hidden">
        @if ($administrators->isNotEmpty())
            <div class="table-responsive">
                <table class="table admin-table">
                    <thead><tr><th>Name</th><th>Email</th><th>Role</th><th>Last sign in</th><th>Status</th><th><span class="visually-hidden">Actions</span></th></tr></thead>
                    <tbody>
                    @foreach ($administrators as $administrator)
                        <tr>
                            <td><strong>{{ $administrator->name }}</strong></td>
                            <td>{{ $administrator->email }}</td>
                            <td>{{ $administrator->roles->pluck('name')->join(', ') ?: 'No role' }}</td>
                            <td>{{ $administrator->last_login_at?->format('j M Y, g:i A') ?? 'Never' }}</td>
                            <td><span class="admin-status {{ $administrator->is_active ? 'status-active' : 'status-rejected' }}">{{ $administrator->is_active ? 'Active' : 'Inactive' }}</span></td>
                            <td class="d-flex gap-2 align-items-center">
                                <a href="{{ route('admin.administrators.edit', $administrator) }}">Edit</a>
                                @if (! auth()->user()->is($administrator))
                                    <form method="POST" action="{{ route('admin.administrators.toggle-active', $administrator) }}">
                                        @csrf @method('PATCH')
                                        <button class="btn btn-sm {{ $administrator->is_active ? 'btn-outline-danger' : 'admin-secondary' }}" type="submit">{{ $administrator->is_active ? 'Deactivate' : 'Reactivate' }}</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
            <div class="p-3">{{ $administrators->links() }}</div>
        @else
            <div class="admin-empty">No administrator accounts match these filters.</div>
        @endif
    </section>
@endsection
