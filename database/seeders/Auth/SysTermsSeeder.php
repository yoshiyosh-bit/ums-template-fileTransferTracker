<?php

namespace Database\Seeders\Auth;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SysTermsSeeder extends Seeder
{
    public function run()
    {
        $sysTerms = [
            ['name' => 'First Semester'],
            ['name' => 'Second Semester'],
            ['name' => 'Summer'],
        ];

        foreach ($sysTerms as $terms) {
            DB::table('sys_terms')->insert([
                'name' => $terms['name'],
                'is_active' => 1,
            ]);
        }
    }
}
