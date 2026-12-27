<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\SaveAdministratorRequest;
use App\Models\User;
use App\Services\AuditLogger;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Spatie\Permission\Models\Role;

class AdministratorController extends Controller
{
    public function index(Request $request): View
    {
        Gate::authorize('admins.manage');

        $search = trim((string) $request->query('search', ''));
        $status = (string) $request->query('status', '');

        $administrators = User::query()
            ->with('roles:id,name')
            ->when($status === 'active', fn (Builder $query): Builder => $query->where('is_active', true))
            ->when($status === 'inactive', fn (Builder $query): Builder => $query->where('is_active', false))
            ->when($search !== '', fn (Builder $query): Builder => $query->where(function (Builder $builder) use ($search): void {
                $builder->where('name', 'like', '%'.$search.'%')
                    ->orWhere('email', 'like', '%'.$search.'%');
            }))
            ->orderBy('name')
            ->paginate(20)
            ->withQueryString();

        return view('admin.administrators.index', [
            'administrators' => $administrators,
            'search' => $search,
            'selectedStatus' => in_array($status, ['active', 'inactive'], true) ? $status : '',
        ]);
    }

    public function create(): View
    {
        Gate::authorize('admins.manage');

        return view('admin.administrators.form', [
            'administrator' => null,
            'roles' => Role::query()->where('guard_name', 'web')->orderBy('name')->pluck('name'),
        ]);
    }

    public function store(SaveAdministratorRequest $request, AuditLogger $audit): RedirectResponse
    {
        $data = $request->validated();
        $administrator = DB::transaction(function () use ($data, $request): User {
            $user = User::query()->create([
                'name' => $data['name'],
                'email' => Str::lower(trim((string) $data['email'])),
                'password' => $data['password'],
                'is_active' => $request->boolean('is_active', true),
            ]);
            $user->assignRole($data['role']);

            return $user;
        });

        $audit->record('admin.created', $request->user(), $administrator, [], [
            'email' => $administrator->email,
            'role' => $data['role'],
            'is_active' => $administrator->is_active,
        ]);

        return redirect()->route('admin.administrators.index')->with('status', 'Administrator account created.');
    }

    public function edit(User $administrator): View
    {
        Gate::authorize('admins.manage');
        $administrator->load('roles:id,name');

        return view('admin.administrators.form', [
            'administrator' => $administrator,
            'roles' => Role::query()->where('guard_name', 'web')->orderBy('name')->pluck('name'),
        ]);
    }

    public function update(SaveAdministratorRequest $request, User $administrator, AuditLogger $audit): RedirectResponse
    {
        $data = $request->validated();
        $newIsActive = $request->boolean('is_active');
        $newRole = $data['role'];

        $this->guardSuperAdministratorSafety($request->user(), $administrator, $newIsActive, $newRole);

        $oldValues = [
            'name' => $administrator->name,
            'email' => $administrator->email,
            'role' => $administrator->roles->first()?->name,
            'is_active' => $administrator->is_active,
        ];

        DB::transaction(function () use ($administrator, $data, $newIsActive, $newRole): void {
            $payload = [
                'name' => $data['name'],
                'email' => Str::lower(trim((string) $data['email'])),
                'is_active' => $newIsActive,
            ];

            if (filled($data['password'] ?? null)) {
                $payload['password'] = $data['password'];
            }

            $administrator->update($payload);
            $administrator->syncRoles([$newRole]);
        });

        $action = $oldValues['is_active'] !== $newIsActive
            ? ($newIsActive ? 'admin.reactivated' : 'admin.deactivated')
            : 'admin.updated';

        $audit->record($action, $request->user(), $administrator, $oldValues, [
            'name' => $administrator->name,
            'email' => $administrator->email,
            'role' => $newRole,
            'is_active' => $newIsActive,
            'password_changed' => filled($data['password'] ?? null),
        ]);

        return redirect()->route('admin.administrators.index')->with('status', 'Administrator account updated.');
    }

    public function toggleActive(Request $request, User $administrator, AuditLogger $audit): RedirectResponse
    {
        Gate::authorize('admins.manage');

        $newIsActive = ! $administrator->is_active;
        $currentRole = $administrator->roles->first()?->name;

        $this->guardSuperAdministratorSafety($request->user(), $administrator, $newIsActive, $currentRole);

        $administrator->update(['is_active' => $newIsActive]);
        $audit->record(
            $newIsActive ? 'admin.reactivated' : 'admin.deactivated',
            $request->user(),
            $administrator,
            ['is_active' => ! $newIsActive],
            ['is_active' => $newIsActive],
        );

        return back()->with('status', $newIsActive ? 'Administrator reactivated.' : 'Administrator deactivated.');
    }

    private function guardSuperAdministratorSafety(
        User $actor,
        User $target,
        bool $newIsActive,
        ?string $newRole,
    ): void {
        if ($actor->is($target) && ! $newIsActive) {
            throw ValidationException::withMessages([
                'is_active' => 'You cannot deactivate your own administrator account.',
            ]);
        }

        $isCurrentlyActiveSuperAdmin = $target->is_active && $target->hasRole('Super Administrator');
        $remainsActiveSuperAdmin = $newIsActive && $newRole === 'Super Administrator';

        if ($isCurrentlyActiveSuperAdmin && ! $remainsActiveSuperAdmin) {
            $otherActiveSuperAdminExists = User::query()
                ->where('is_active', true)
                ->whereKeyNot($target->id)
                ->role('Super Administrator')
                ->exists();

            if (! $otherActiveSuperAdminExists) {
                throw ValidationException::withMessages([
                    'role' => 'At least one active Super Administrator account must remain.',
                ]);
            }
        }
    }
}
