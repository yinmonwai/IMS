<?php

namespace Database\Seeders;

use App\Models\MachineType;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MachineTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('machine_types')->truncate();
        MachineType::create([
            'name_mm' => 'စက်ပစ္စည်း',
            'name' => 'Machinery equipment',
        ]);

        MachineType::create([
            'name_mm' => 'လုပ်ငန်းသုံးပစ္စည်း',
            'name' => 'Business equipment',
        ]);

        MachineType::create([
            'name_mm' => 'ဆောက်လုပ်ရေးသုံးပစ္စည်း',
            'name' => 'Construction material',
        ]);
    }
}
