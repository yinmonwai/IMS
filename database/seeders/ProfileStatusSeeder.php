<?php

namespace Database\Seeders;

use App\Models\ProfileStatus;
use App\Models\ProfileStatusDetail;
use Illuminate\Database\Seeder;

class ProfileStatusSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        ProfileStatusDetail::truncate();
        $status = [
            ['id' => 1, 'status_id' => 0, 'description' => 'Sendback'],
            ['id' => 2, 'status_id' => 1, 'description' => 'Applied/In Process'],
            ['id' => 3, 'status_id' => 2, 'description' => 'Approve'],
            ['id' => 4, 'status_id' => 3, 'description' => 'Reject'],
            ['id' => 5, 'status_id' => 4, 'description' => 'Assign'],
            ['id' => 6, 'status_id' => 5, 'description' => 'Submitted'],
            ['id' => 7, 'status_id' => 6, 'description' => 'Turn Down'],
            ['id' => 8, 'status_id' => 7, 'description' => 'Resubmit'],
            ['id' => 9, 'status_id' => 8, 'description' => 'Save Draft'],
        ];
        foreach ($status as $st) {
            ProfileStatusDetail::create($st);
        }
    }
}
