<?php

namespace Database\Seeders;

use App\Models\Table;
use Illuminate\Database\Seeder;

class TableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        for ($number = 1; $number <= 30; $number++) {
            Table::updateOrCreate(
                ['table_number' => $number],
                ['is_active' => true]
            );
        }
    }
}