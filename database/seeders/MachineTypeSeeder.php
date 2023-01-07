<?php

namespace Database\Seeders;

use App\Models\MachineType;
use Illuminate\Database\Seeder;

class MachineTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        MachineType::create([
            'name' => 'စက်ပစ္စည်း',
        ]);

        MachineType::create([
            'name' => 'လုပ်ငန်းသုံးပစ္စည်း',
        ]);

        MachineType::create([
            'name' => 'ဆောက်လုပ်ရေးသုံးပစ္စည်း',
        ]);
    }
}
