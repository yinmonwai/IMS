<?php

namespace Database\Seeders;

use App\Models\ApplicationType;
use Illuminate\Database\Seeder;

class ApplicationTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        ApplicationType::where('category_id', 1)->where('formNo', 'BO16')->update([
            'Fee' => 5000,
            'mmFee' => '၅၀၀၀',
        ]);
    }
}
