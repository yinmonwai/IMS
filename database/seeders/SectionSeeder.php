<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Section;

class SectionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Section::create([
            'SectionName' => 'All Sections',
            'SectinNameMM' => 'All Sections'
        ]);

        Section::create([
            'SectionName' => 'Labour Section',
            'SectinNameMM' => 'Labour Section'
        ]);

        Section::create([
            'SectionName' => 'Item Section',
            'SectinNameMM' => 'Item Section'
        ]);
        
        Section::create([
            'SectionName' => 'Finance Section',
            'SectinNameMM' => 'Finance Section'
        ]);

        Section::create([
            'SectionName' => 'Export/Import Section',
            'SectinNameMM' => 'Export/Import Section'
        ]);
    }
}
