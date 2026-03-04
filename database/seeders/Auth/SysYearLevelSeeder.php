<?php

namespace Database\Seeders\Auth;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SysYearLevelSeeder extends Seeder
{
    public function run()
    {
        $yearLevel = [
            ['academic_group_id' => 3, 'name' => 'Pre School'],
            ['academic_group_id' => 2, 'name' => 'Secondary'],
            ['academic_group_id' => 6, 'name' => 'Senior High School'],
            ['academic_group_id' => 1, 'name' => 'Tertiary'],
            ['academic_group_id' => 5, 'name' => 'LAW'],
            ['academic_group_id' => 8, 'name' => 'GS-CPT'],
            ['academic_group_id' => 9, 'name' => 'GS-MLAW'],
            ['academic_group_id' => 10, 'name' => 'GS-SSP'],
        ];

        foreach ($yearLevel as $year) {
            DB::table('sys_year_levels')->insert([
                'academic_group_id' => $year['academic_group_id'],
                'name' => $year['name'],
                'is_active' => 1,
            ]);
        }
    }
}
