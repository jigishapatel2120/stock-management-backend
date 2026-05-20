<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Store;
class StoreSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Store::insert([
            ['store_name'=>'Mumbai', 'branch_code' => '1'],
            ['store_name'=>'Surat', 'branch_code' => '2'],
            ['store_name'=>'Ahmedabad', 'branch_code' => '3']
        ]);
    }
}
