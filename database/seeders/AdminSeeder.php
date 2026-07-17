<?php

namespace Database\Seeders;

use App\Models\Admin;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        Admin::create([
            'username'=>'Yudha',
            'email'=>'admin1@gmail.com',
            'password'=>Hash::make('yudha123'),
            'role'=>'admin'
        ]);
    }
}
