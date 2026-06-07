<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash; // ضرورية باش نشفرو الكلمة السرية

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. حساب الـ Admin الرئيسي
        User::create([
            'name' => 'Hasnae Habbach',
            'email' => 'admin@worksync.ma',
            'password' => Hash::make('admin1234'),
            'role' => 'admin',
            'chef_equipe_id' => null,
            'employe_id' => null,
        ]);

        // 2. حساب شيف إيكيب للتجريب
        User::create([
            'name' => 'Youssef Benali',
            'email' => 'youssef@worksync.ma',
            'password' => Hash::make('chef1234'),
            'role' => 'chef',
            'chef_equipe_id' => 1, // كيفترض بلي عندك ديجا شيف بـ ID رقم 1 ف جدول chefs_equipe
            'employe_id' => null,
        ]);

        // 3. حساب خدام (Employé) للتجريب
        User::create([
            'name' => 'Karim Alami',
            'email' => 'karim@worksync.ma',
            'password' => Hash::make('user1234'),
            'role' => 'employe',
            'chef_equipe_id' => null,
            'employe_id' => 1, // كيفترض بلي عندك ديجا خدام بـ ID رقم 1 ف جدول employes
        ]);
    }
}