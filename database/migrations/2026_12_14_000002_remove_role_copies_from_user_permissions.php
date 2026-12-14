<?php

use App\Models\User;
use Illuminate\Database\Migrations\Migration;
use Spatie\Permission\PermissionRegistrar;

/*
 * The user form used to copy a role's permissions onto the user as direct
 * permissions, so removing a permission from a role didn't take it away from
 * people who already had the role. Drop those copies: everyone keeps exactly
 * the access they have now, and roles work as expected from here on.
 */
return new class extends Migration
{
    public function up(): void
    {
        User::query()->with(['roles.permissions', 'permissions'])->each(function (User $user) {
            $fromRoles = $user->roles->flatMap->permissions->pluck('id')->unique();
            $copies = $user->permissions->pluck('id')->intersect($fromRoles);

            if ($copies->isNotEmpty()) {
                $user->permissions()->detach($copies->all());
            }
        });

        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }

    public function down(): void {}
};
