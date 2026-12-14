<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

uses(RefreshDatabase::class);

function usersManager(): User
{
    $role = Role::findOrCreate('super admin', 'web');
    $role->givePermissionTo(collect(['view', 'create', 'edit'])->map(fn ($a) => Permission::findOrCreate("admin.users.{$a}", 'web')));

    return tap(User::factory()->create())->assignRole($role);
}

test('a role\'s permissions are not copied onto the user, so changing the role changes their access', function () {
    $editor = Role::findOrCreate('editor', 'web');
    $editor->givePermissionTo([Permission::findOrCreate('admin.blogs.view', 'web'), Permission::findOrCreate('admin.blogs.create', 'web')]);
    Permission::findOrCreate('admin.pages.view', 'web');

    $this->actingAs(usersManager())->post(route('admin.users.store'), [
        'name' => 'Riya',
        'email' => 'riya@example.test',
        'password' => 'a-long-password-123',
        'password_confirmation' => 'a-long-password-123',
        'status' => 'active',
        'roles' => ['editor'],
        // the old form sent the role's permissions as well; an extra one is kept
        'permissions' => ['admin.blogs.view', 'admin.blogs.create', 'admin.pages.view'],
    ])->assertSessionHasNoErrors();

    $user = User::where('email', 'riya@example.test')->firstOrFail();
    expect($user->getDirectPermissions()->pluck('name')->all())->toBe(['admin.pages.view'])
        ->and($user->can('admin.blogs.create'))->toBeTrue();

    $editor->revokePermissionTo('admin.blogs.create');

    expect($user->fresh()->can('admin.blogs.create'))->toBeFalse()
        ->and($user->fresh()->can('admin.pages.view'))->toBeTrue();
});
