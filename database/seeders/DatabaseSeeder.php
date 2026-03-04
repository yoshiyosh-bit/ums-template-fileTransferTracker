<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

use Database\Seeders\Auth\SysAcademicGroupsSeeder;
use Database\Seeders\Auth\SysDepartments;
use Database\Seeders\Auth\SrmUser;
use Database\Seeders\Auth\SrmPrograms;
use Database\Seeders\Auth\SysAddressProvincesSeeder;
use Database\Seeders\Auth\SysAddressTownsSeeder;
use Database\Seeders\Auth\SysEmployeePosition;
use Database\Seeders\Auth\SysEmployeeRank;
use Database\Seeders\Auth\SysEmployeeType;
use Database\Seeders\Auth\SysEmployeeStatus;
use Database\Seeders\Auth\SysTermsSeeder;
use Database\Seeders\Auth\SysYearLevelSeeder;
use Database\Seeders\Auth\SysYearLevelDetailsSeeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            SysAcademicGroupsSeeder::class,
            SysDepartments::class,
            SrmUser::class,
            SrmPrograms::class,
            SysAddressProvincesSeeder::class,
            SysAddressTownsSeeder::class,
            SysEmployeePosition::class,
            SysEmployeeRank::class,
            SysEmployeeType::class,
            SysEmployeeStatus::class,
            SysTermsSeeder::class,
            SysYearLevelSeeder::class,
            SysYearLevelDetailsSeeder::class,
        ]);
    }
}
