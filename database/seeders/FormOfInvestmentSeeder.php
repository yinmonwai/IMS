<?php

namespace Database\Seeders;

use App\Models\FormOfInvestment;
use Illuminate\Database\Seeder;

class FormOfInvestmentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        FormOfInvestment::truncate();
        $columns = ['id', 'descriptionNameMM', 'descriptionNameENG', 'ExportTypeEN', 'ExportTypeMM'];

        $items = [
            [1, 'ရာခိုင်နှုန်းပြည့်မြန်မာနိုင်ငံသားရင်းနှီးမြုပ်နှံမှု', 'Wholly Myanmar Citizen Investment', 'Local Export', 'ပြည်ပတွင်ရာနှုန်းပြည့်ရောင်းချခြင်း'],
            [2, 'ရာခိုင်နှုန်းပြည့်နိုင်ငံခြား ရင်းနှီးမြုပ်နှံမှု', 'Wholly Foreign Owned', 'Local Export', 'ပြည်တွင်းတွင်ရာနှုန်းပြည့်ရောင်းချခြင်း'],
            [3, 'မြန်မာနိုင်ငံသားရင်းနှီးမြုပ်နှံမှု', 'Myanmar Citizen Investment', 'Foreign Export', 'ပြည်ပသို့တင်ပို့ရောင်းချခြင်း'],
            [4, 'ဖက်စပ်ရင်းနှီးမြုပ်နှံမှု', 'Joint Venture', 'Foreign/Local Export', 'ပြည်တွင်း/ပြည်ပ တင်ပို့ရောင်းချခြင်း'],
        ];

        FormOfInvestment::unguard(false);
        foreach ($items as $item) {
            FormOfInvestment::create(array_combine($columns, $item));
        }
    }
}
