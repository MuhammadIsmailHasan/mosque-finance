<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Database\Seeder;
use RuntimeException;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $email = config('admin.email');
        $password = config('admin.default_password');

        if (! $email || ! $password) {
            throw new RuntimeException('Isi ADMIN_EMAIL dan ADMIN_DEFAULT_PASSWORD di .env sebelum seeding.');
        }

        User::query()->firstOrCreate(['email' => $email], [
            'name' => config('admin.name'),
            'password' => $password,
            'must_change_password' => true,
        ]);

        $defaults = [
            'opening_balance' => '20000000',
            'opening_date' => '2026-12-01',
            'ketua_name' => '',
            'bendahara_name' => '',
            'sekretaris_name' => '',
            'penasehat_name' => '',
        ];

        foreach ($defaults as $key => $value) {
            if (Setting::query()->whereKey($key)->doesntExist()) {
                Setting::write($key, $value);
            }
        }

        $categories = [
            'income' => ['Infaq Jumat', 'Kotak Amal', 'Donasi', 'Lain-lain'],
            'expense' => ['Listrik & Air', 'Kebersihan', 'Perlengkapan', 'Kegiatan', 'Lain-lain'],
        ];

        foreach ($categories as $type => $names) {
            foreach ($names as $name) {
                Category::query()->firstOrCreate(['type' => $type, 'name' => $name]);
            }
        }
    }
}
