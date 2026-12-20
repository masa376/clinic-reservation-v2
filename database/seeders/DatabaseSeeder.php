<?php

namespace Database\Seeders;

use App\Models\{User, ExamType, Doctor, Patient};
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::create([
            'name' => '管理者 太郎',
            'email' => 'admin@example.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'job_title' => '事務長',
        ]);
        User::create([
            'name' => '受付 花子',
            'email' => 'staff@example.com',
            'password' => Hash::make('password'),
            'role' => 'staff',
            'job_title' => '受付',
        ]);


        // 検査種別、メニュー
        $xray = ExamType::create([
            'name' => '一般撮影',
            'preparation_notes' => '金属のついた衣類やアクセサリーは外していただきます。'
        ]);
        $ct = ExamType::create([
            'name' => 'CT',
            'preparation_notes' => '金属類は外していただきます。造影検査の方は事前に案内します。'
        ]);
        $mri = ExamType::create([
            'name' => 'MRI',
            'preparation_notes' => 'ペースメーカーなど体内に金属がある方は、必ず事前にお知らせください。'
        ]);
        $us = ExamType::create([
            'name' => '超音波',
            'preparation_notes' => '腹部の検査は、検査前6時間の食事をお控えください。'
        ]);

        $xray->menus()->create([
            'name' => '胸部X線',
            'duration_minutes' => 10
        ]);
        $ct->menus()->create([
            'name' => '頭部CT',
            'duration_minutes' => 15
        ]);
        $ct->menus()->create([
            'name' => '胸腹部CT',
            'duration_minutes' => 20
        ]);
        $mri->menus()->create([
            'name' => '頭部MRI',
            'duration_minutes' => 30
        ]);
        $mri->menus()->create([
            'name' => '腰椎MRI',
            'duration_minutes' => 30
        ]);
        $us->menus()->create([
            'name' => '腹部エコー',
            'duration_minutes' => 20
        ]);

        // 医師
        Doctor::create([
            'name' => '山田 一郎',
            'specialty' => '放射線科'
        ]);
        Doctor::create([
            'name' => '佐藤 恵',
            'specialty' => '内科'
        ]);

        // 患者（ダミー20人）
        Patient::factory(20)->create();
    }
}
