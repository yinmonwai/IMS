<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        $this->call([
            Fresh::class,
            MachineTypeSeeder::class,
            HsCodeSeeder::class,
            RegionSeeder::class,
            WorkPermitDurationSeeder::class,
            BusinessSystemSeeder::class,
            AttachDescriptionSeeder::class,
            FormOfInvestmentSeeder::class,
            ExportTypeSeeder::class,
            TermRangeSeeder::class,
            CreditorRelationSeeder::class,
            NationalitySeeder::class,
            AssignSwitchSeeder::class,

            PermitEndorsementTypeSeeder::class,
            EducationBackgroundSeeder::class,
            BusinessSectorSeeder::class,
            BusinessZoneSeeder::class,
            ProfileStatusSeeder::class,
            ApplyApproveDateSeeder::class,
        ]);
    }
}
