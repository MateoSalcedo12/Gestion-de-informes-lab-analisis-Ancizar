<?php

use App\Models\User;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

return new class extends Migration
{
    public function up(): void
    {
        $guard = 'web';

        Role::findOrCreate('Administrador', $guard);
        Role::findOrCreate('Cliente', $guard);

        $adminRole = Role::where('name', 'Administrador')->where('guard_name', $guard)->first();
        $clienteRole = Role::where('name', 'Cliente')->where('guard_name', $guard)->first();

        if (! $adminRole || ! $clienteRole) {
            return;
        }

        $adminEmail = config('laab.admin_email', 'admin@laab.com');
        $adminId = DB::table('users')->where('email', $adminEmail)->value('id');
        $modelType = User::class;

        DB::table('model_has_roles')->where('model_type', $modelType)->delete();

        $userIds = DB::table('users')->pluck('id');

        foreach ($userIds as $uid) {
            if ($adminId && (int) $uid === (int) $adminId) {
                DB::table('model_has_roles')->insert([
                    'role_id' => $adminRole->id,
                    'model_type' => $modelType,
                    'model_id' => $uid,
                ]);
            } else {
                DB::table('model_has_roles')->insert([
                    'role_id' => $clienteRole->id,
                    'model_type' => $modelType,
                    'model_id' => $uid,
                ]);
            }
        }

        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }

    public function down(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }
};
