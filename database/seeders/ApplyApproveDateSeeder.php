<?php

namespace Database\Seeders;

use App\Models\Profile;
use Illuminate\Database\Seeder;

class ApplyApproveDateSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $submitted_profiles = Profile::where('status', 1)->get();
        $approved_profiles = Profile::where('status', 2)->get();
        $sendback_profiles = Profile::where('status', 0)->whereNotNull('remark')->get();

        foreach ($submitted_profiles as $p) {
            $p->update([
                'apply_date' => $p->updated_at,
            ]);
        }

        foreach ($approved_profiles as $p) {
            $p->update([
                'apply_date' => $p->updated_at,
                'ApproveDate' => $p->updated_at,
            ]);
        }

        foreach ($sendback_profiles as $p) {
            $p->update([
                'apply_date' => $p->updated_at,
            ]);
        }
    }
}
