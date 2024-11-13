<?php

namespace Database\Seeders;

use App\Models\BusinessZone;
use Illuminate\Database\Seeder;

class BusinessZoneSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $columns = ['name', 'nameMM', 'region_id'];

        $items = [
            ['South Dagon Ywar Thar Gyi Zone', 'ဒဂုံတောင်ရွာသာကြီးစက်မှုဇုန်', 13,],
            ['North Okkalapa Zone', 'မြောက်ဥက္ကလာပစက်မှုဇုန်', 13,],
            ['Thi La Wa Zone', 'သီလဝါစက်မှုဇုန်', 13,],
            ['Shwe Pyi Thar Zone 3', 'ရွှေပြည်သာစက်မှုဇုန်(၃)', 13,],
            ['Shwe Pyi Thar Zone 4', 'ရွှေပြည်သာစက်မှုဇုန်(၄)', 13,],
            ['Pyin Ma Pin Zone', 'ပျဉ်းမပင်စက်မှုဇုန်', 13,],
            ['Hlaing Thar Yar Zone 2', 'လှိုင်သာယာစက်မှုဇုန်(၂)', 13,],
            ['Hlaing Thar Yar Zone 3', 'လှိုင်သာယာစက်မှုဇုန်(၃)', 13,],
            ['Hlaing Thar Yar Zone 4', 'လှိုင်သာယာစက်မှုဇုန်(၄)', 13,],
            ['Hlaing Thar Yar Zone 6', 'လှိုင်သာယာစက်မှုဇုန်(၆)', 13,],
            ['Hlaing Thar Yar Zone 7', 'လှိုင်သာယာစက်မှုဇုန်(၇)', 13,],
        ];

        foreach ($items as $item) {
            BusinessZone::create(array_combine($columns, $item));
        }

        $modified_items = [
            'မြောက်ဒဂုံ စက်မှုဇုန်' => 'ဒဂုံမြို့သစ်(မြောက်ပိုင်း)စက်မှုဇုန်',
            'မြောင်းတကာသံမဏိစက်ရုံတည်ထောင်စက်မှုဇုန်' => 'မြောင်းတကာစက်မှုဇုန်',
            'ရွှေပြည်သာ အမှတ်(၁) စက်မှုဇုန်' => 'ရွှေပြည်သာစက်မှုဇုန်(၁)',
            'ရွှေပြည်သာ အမှတ်(၂/၃/၄) စက်မှုဇုန်' => 'ရွှေပြည်သာစက်မှုဇုန်(၂)',
            'ဝါးတရာသစ်အခြေခံစက်မှုလုပ်ငန်း' => 'ဝါးတရာစက်မှုဇုန်',
            'ရန်ကုန်တိုင်းစက်မှုဇုန်' => 'ရန်ကုန်စက်မှုဇုန်',
            'လှိုင်သာယာစက်မှုဇုန် အမှတ်(၁/၂/၃/၄/၆/၇)' => 'လှိုင်သာယာစက်မှုဇုန်(၁)',
            'လှိုင်သာယာစက်မှုဇုန် အမှတ်(၅)' => 'လှိုင်သာယာစက်မှုဇုန်(၅)',
        ];

        foreach ($modified_items as $key => $item) {
            BusinessZone::where('nameMM', $key)->update([
                'nameMM' => $item,
            ]);
        }
    }
}
