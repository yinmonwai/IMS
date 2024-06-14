<?php

namespace Database\Seeders;

use App\Models\Section;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;

class SectionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Schema::disableForeignKeyConstraints();
        Section::truncate();
        Schema::enableForeignKeyConstraints();

        $columns = ['id', 'SectionName', 'SectionNameMM'];
        $values = [
            [1, 'All Sections', 'All Sections'],
            [2, 'Labour', 'Labour'],
            [3, 'Export/Import', 'Export/Import'],
            [4, 'Finance', 'Finance'],
            [5, 'Inspection', 'Inspection'],
            [6, 'OSS', 'OSS'],
        ];

        foreach ($values as $value) {
            Section::create(array_combine($columns, $value));
        }
    }
}
