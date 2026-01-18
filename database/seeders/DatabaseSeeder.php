<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // สั่งให้เรียกไฟล์ Seeder ย่อยที่เราสร้างไว้
        $this->call([
            BrandSeeder::class,  // ต้องรัน Brand ก่อนเสมอ เพราะ EVCar ต้องใช้ id จาก Brand
            EVCarSeeder::class,
        ]);
    }
}