<?php

use App\Models\Permission;
use App\Models\Role;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Tambah permission `test.send-link` (Kirim link tes eksternal DISC/MBTI)
     * yang di-assign ke role Admin HR. Idempotent: tidak akan duplikat jika
     * permission atau assignment-nya sudah ada.
     */
    public function up(): void
    {
        $permission = Permission::firstOrCreate(
            ['key' => 'test.send-link'],
            ['label' => 'Kirim link tes eksternal DISC/MBTI', 'group' => 'Tes'],
        );

        $role = Role::where('key', 'hr_admin')->first();

        if ($permission !== null && $role !== null) {
            $assigned = DB::table('permission_role')
                ->where('permission_id', $permission->id)
                ->where('role_id', $role->id)
                ->exists();

            if (! $assigned) {
                DB::table('permission_role')->insert([
                    'permission_id' => $permission->id,
                    'role_id' => $role->id,
                ]);
            }
        }
    }

    public function down(): void
    {
        $permission = Permission::where('key', 'test.send-link')->first();

        if ($permission !== null) {
            DB::table('permission_role')
                ->where('permission_id', $permission->id)
                ->where('role_id', Role::where('key', 'hr_admin')->value('id'))
                ->delete();
        }
    }
};
