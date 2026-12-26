<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RolePermissionSeeder extends Seeder
{
    /** @var array<string, list<string>> */
    private const ROLE_PERMISSIONS = [
        'Super Administrator' => ['*'],
        'Choir Administrator' => [
            'dashboard.view', 'reports.view', 'reports.export',
            'applications.view', 'applications.manage', 'applications.review', 'applications.decide',
            'interviews.manage', 'members.view', 'members.manage',
            'music.manage', 'videos.manage', 'events.manage', 'announcements.manage', 'galleries.manage',
            'contact_messages.manage',
        ],
        'Membership Manager' => [
            'dashboard.view', 'applications.view', 'applications.manage', 'applications.review',
            'interviews.manage', 'members.view', 'members.manage',
        ],
        'Media Manager' => [
            'dashboard.view', 'music.manage', 'videos.manage', 'galleries.manage',
        ],
        'Events Manager' => [
            'dashboard.view', 'events.manage', 'announcements.manage', 'galleries.manage',
        ],
    ];

    /** @var list<string> */
    private const PERMISSIONS = [
        'dashboard.view',
        'admins.manage', 'roles.manage', 'settings.manage', 'audit.view',
        'reports.view', 'reports.export',
        'applications.view', 'applications.manage', 'applications.review', 'applications.decide',
        'interviews.manage', 'members.view', 'members.manage',
        'music.manage', 'videos.manage', 'events.manage', 'announcements.manage',
        'galleries.manage', 'contact_messages.manage',
    ];

    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $permissions = collect(self::PERMISSIONS)
            ->map(fn (string $name): Permission => Permission::findOrCreate($name, 'web'));

        foreach (self::ROLE_PERMISSIONS as $roleName => $rolePermissions) {
            $role = Role::findOrCreate($roleName, 'web');

            $role->syncPermissions($rolePermissions === ['*']
                ? $permissions
                : $permissions->whereIn('name', $rolePermissions));
        }

        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }
}
