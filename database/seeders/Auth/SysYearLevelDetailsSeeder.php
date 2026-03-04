<?php

namespace Database\Seeders\Auth;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SysYearLevelDetailsSeeder extends Seeder
{
    public function run()
    {
        $yearLevel = [
            ['year_level_id' => 1, 'code' => 1, 'name' => 'Nursery', 'order' => 1],
            ['year_level_id' => 1, 'code' => 2, 'name' => 'Preparatory', 'order' => 2],
            ['year_level_id' => 1, 'code' => 3, 'name' => 'Kinder', 'order' => 3],
            ['year_level_id' => 1, 'code' => 1, 'name' => 'Grade 1', 'order' => 1],
            ['year_level_id' => 1, 'code' => 2, 'name' => 'Grade 2', 'order' => 2],
            ['year_level_id' => 1, 'code' => 3, 'name' => 'Grade 3', 'order' => 3],
            ['year_level_id' => 1, 'code' => 4, 'name' => 'Grade 4', 'order' => 4],
            ['year_level_id' => 1, 'code' => 5, 'name' => 'Grade 5', 'order' => 5],
            ['year_level_id' => 1, 'code' => 6, 'name' => 'Grade 6', 'order' => 6],
            ['year_level_id' => 2, 'code' => 7, 'name' => 'Grade 7', 'order' => 1],
            ['year_level_id' => 2, 'code' => 8, 'name' => 'Grade 8', 'order' => 2],
            ['year_level_id' => 2, 'code' => 9, 'name' => 'Grade 9', 'order' => 3],
            ['year_level_id' => 2, 'code' => 10, 'name' => 'Grade 10', 'order' => 4],
            ['year_level_id' => 3, 'code' => 11, 'name' => 'Grade 11', 'order' => 1],
            ['year_level_id' => 3, 'code' => 12, 'name' => 'Grade 12', 'order' => 2],
            ['year_level_id' => 4, 'code' => 1, 'name' => '1st Year', 'order' => 1],
            ['year_level_id' => 4, 'code' => 2, 'name' => '2nd Year', 'order' => 2],
            ['year_level_id' => 4, 'code' => 3, 'name' => '3rd Year', 'order' => 3],
            ['year_level_id' => 4, 'code' => 4, 'name' => '4th Year', 'order' => 4],
        ];

        foreach ($yearLevel as $year) {
            DB::table('sys_year_levels_details')->insert([
                'year_level_id' => $year['year_level_id'],
                'code' => $year['code'],
                'name' => $year['name'],
                'order' => $year['order'],
            ]);
        }
    }
}
