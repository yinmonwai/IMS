<?php

namespace Database\Seeders;

use App\Models\ExportType;
use Illuminate\Database\Seeder;

class ExportTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $types = [
            ['id' => 1, 'ExportTypeEN' => 'Wholly Foreign Sale', 'ExportTypeMM' => 'ပြည်ပတွင်ရာနှုန်းပြည့်ရောင်းချခြင်း'],
            ['id' => 2, 'ExportTypeEN' => 'Wholly Local Sale', 'ExportTypeMM' => 'ပြည်တွင်းတွင်ရာနှုန်းပြည့်ရောင်းချခြင်း'],
            ['id' => 3, 'ExportTypeEN' => 'Foreign Sale', 'ExportTypeMM' => 'ပြည်ပသို့တင်ပို့ရောင်းချခြင်း'],
            ['id' => 4, 'ExportTypeEN' => 'Foreign/Local Sale', 'ExportTypeMM' => 'ပြည်တွင်း/ပြည်ပ တင်ပို့ရောင်းချခြင်း'],
        ];
        foreach ($types as $type) {
            ExportType::create($type);
        }
    }
}
