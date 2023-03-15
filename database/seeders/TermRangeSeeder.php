<?php

namespace Database\Seeders;
use App\Models\TermRange;
use Illuminate\Database\Seeder;

class TermRangeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        TermRange::truncate();
        TermRange::create([
            'termrange_en' => '1 year or less',
            'termrange_mm' => '1 year or less',
        ]);
        TermRange::create([
            'termrange_en' => 'More than 1 year',
            'termrange_mm' => 'More than 1 year',
        ]);
        TermRange::create([
            'termrange_en' => 'No age',
            'termrange_mm' => 'No age',
        ]);
        TermRange::create([
            'termrange_en' => 'Unknown',
            'termrange_mm' => 'Unknown',
        ]);
    }
}
