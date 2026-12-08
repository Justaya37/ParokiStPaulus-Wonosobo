<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class RoleAndUserSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Seed Roles
        $roles = [
            [
                'name' => 'admin_sekretariat',
                'display_name' => 'Admin Sekretariat',
                'deskripsi' => 'Pengelola administrasi umum, pengguna, jadwal peribadatan, dan data master paroki.',
            ],
            [
                'name' => 'romo_paroki',
                'display_name' => 'Romo Paroki',
                'deskripsi' => 'Imam paroki pembimbing rohani, pengelola sapaan renungan, dan pengawas data master.',
            ],
            [
                'name' => 'tim_komsos',
                'display_name' => 'Tim Komsos / OMK',
                'deskripsi' => 'Pengelola publikasi media warta berita, dokumentasi, dan galeri paroki.',
            ],
            [
                'name' => 'guest',
                'display_name' => 'Guest / Umat Umum',
                'deskripsi' => 'Umat dan publik umum yang mengakses informasi publik (Read-Only tanpa login).',
            ],
        ];

        foreach ($roles as $r) {
            Role::firstOrCreate(['name' => $r['name']], $r);
        }

        $adminRole = Role::where('name', 'admin_sekretariat')->first();
        $romoRole = Role::where('name', 'romo_paroki')->first();
        $komsosRole = Role::where('name', 'tim_komsos')->first();

        // 2. Seed Initial Administrative Accounts
        // Password can be overridden via environment variables for security in production
        $defaultPassword = env('INITIAL_APP_PASSWORD', 'ParokiWonosobo2026!');

        $seedUsers = [
            [
                'email' => 'admin@parokiwonosobo.org',
                'role_id' => $adminRole->id,
                'name' => 'Sekretariat Paroki St. Paulus',
                'no_hp' => '081234567890',
            ],
            [
                'email' => 'romo@parokiwonosobo.org',
                'role_id' => $romoRole->id,
                'name' => 'Romo Paroki Santo Paulus',
                'no_hp' => '081234567891',
            ],
            [
                'email' => 'komsos@parokiwonosobo.org',
                'role_id' => $komsosRole->id,
                'name' => 'Tim Komsos & OMK Wonosobo',
                'no_hp' => '081234567892',
            ],
        ];

        foreach ($seedUsers as $seedUser) {
            $user = User::firstOrNew(['email' => $seedUser['email']]);
            if (!$user->exists) {
                $user->name = $seedUser['name'];
                $user->password = Hash::make($defaultPassword);
                $user->no_hp = $seedUser['no_hp'];
                $user->role_id = $seedUser['role_id'];
                $user->status_aktif = true;
                $user->save();
            }
        }
    }
}

