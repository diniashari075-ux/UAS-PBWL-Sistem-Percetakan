<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('tb_users')->updateOrInsert(
            ['user_name' => 'admin'],
            [
                'user_password' => Hash::make('admin12345'),
                'user_namalengkap' => 'Administrator',
                'user_aktif' => 1,
            ]
        );
    }
}
