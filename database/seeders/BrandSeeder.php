<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BrandSeeder extends Seeder {
    public function run() {
        DB::table('brands')->insert([
            ['id' => 1, 'brd_name' => 'Tesla'],
            ['id' => 2, 'brd_name' => 'Nissan'],
            ['id' => 3, 'brd_name' => 'MG'],
        ]);
    }
}