<?php

namespace Database\Seeders;

use App\Models\WorkPermitDuration;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class WorkPermitDurationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('work_permit_durations')->truncate();
        WorkPermitDuration::create([
            'duration' => '6 months',
            'duration_mm' => '၆လ',
        ]);
        WorkPermitDuration::create([
            'duration' => '1 year',
            'duration_mm' => '၁နှစ်',
        ]);
        WorkPermitDuration::create([
            'duration' => '1 and a half years',
            'duration_mm' => '၁နှစ်ခွဲ',
        ]);
        WorkPermitDuration::create([
            'duration' => '2 years',
            'duration_mm' => '၂နှစ်',
        ]);
        WorkPermitDuration::create([
            'duration' => '2 years and above',
            'duration_mm' => '၂နှစ်နှင့်အထက်',
        ]);
    }
}
