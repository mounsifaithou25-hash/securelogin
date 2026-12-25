<?php
namespace Database\Seeders;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        foreach ([['admin', env('ADMIN_PASSWORD', 'Admin@SecureLogin2026')], ['user', env('USER_PASSWORD', 'User@SecureLogin2026')]] as [$role, $password]) {
            User::firstOrNew(['email' => "$role@securelogin.test"])
                ->forceFill(['name' => ucfirst($role), 'password' => $password, 'role' => $role, 'is_active' => true])
                ->save();
        }
    }
}
