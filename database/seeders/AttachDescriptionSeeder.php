<?php

namespace Database\Seeders;

use App\Models\AttachDescription;
use Illuminate\Database\Seeder;

class AttachDescriptionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        AttachDescription::create([
            'name' => 'Sale Contract',
        ]);

        AttachDescription::create([
            'name' => 'Invoice',
        ]);

        AttachDescription::create([
            'name' => 'MIC Permit (Form 6)',
        ]);

        AttachDescription::create([
            'name' => 'Recommendation Letter',
        ]);
    }
}
