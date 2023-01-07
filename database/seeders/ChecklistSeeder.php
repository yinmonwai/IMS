<?php

namespace Database\Seeders;

use App\Models\AppTypeChecklist;
use Illuminate\Database\Seeder;

class ChecklistSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        AppTypeChecklist::create([
            'applicationType_id' => 1,
            'checklist' => 'မြန်မာနိုင်ငံသို့ရောက်ရှိပြီးသတ်မှတ်ကာလအတွင်းလျှောက်ထားခြင်းဖြစ်ပါသည်။',
        ]);

        AppTypeChecklist::create([
            'applicationType_id' => 1,
            'checklist' => 'အဆိုပြုချက်ကျော်လွန်ခြင်းမရှိပါ။',
        ]);

        AppTypeChecklist::create([
            'applicationType_id' => 1,
            'checklist' => 'ဘွဲ့လက်မှတ် သို့မဟုတ် ကျွမ်းကျင်မှုအထောက်အထား တင်ပြနိုင်ပါသည်။',
        ]);

        AppTypeChecklist::create([
            'applicationType_id' => 1,
            'checklist' => 'ယခင်ကော်မရှင်ခန့်ထားခွင့်ရရှိထားသူဖြစ်ပါသည်။',
        ]);

        AppTypeChecklist::create([
            'applicationType_id' => 1,
            'checklist' => 'ကော်မရှင်ခွင့်ပြုမိန့်စက်ရုံမှပြောင်းရွှေ့လာသူဖြစ်ပါသည်။',
        ]);

        AppTypeChecklist::create([
            'applicationType_id' => 1,
            'checklist' => 'သတ်မှတ်ဝန်ဆောင်ခသွင်းထားပြီးဖြစ်ပါသည်။',
        ]);

        AppTypeChecklist::create([
            'applicationType_id' => 1,
            'checklist' => 'ပူးတွဲတင်ပြရမည့်အချက်များပြည့်စုံပါသည်။',
        ]);

        AppTypeChecklist::create([
            'applicationType_id' => 1,
            'checklist' => 'မြန်မာနိုင်ငံရင်းနှီးမြှုပ်နှံမှုဥပဒေပုဒ်မ ၅၁(က) အရ ၆လ ခန့်ထားခွင့်ပြုနိုင်ပါသည်။',
        ]);

        AppTypeChecklist::create([
            'applicationType_id' => 2,
            'checklist' => 'ကုမ္ပဏီ တင်ပြစာ',
        ]);

        AppTypeChecklist::create([
            'applicationType_id' => 2,
            'checklist' => 'BOD ထောက်ခံစာ',
        ]);

        AppTypeChecklist::create([
            'applicationType_id' => 2,
            'checklist' => 'ကွင်းဆင်းစစ်ဆေး အတည်ပြုပြီး',
        ]);

        AppTypeChecklist::create([
            'applicationType_id' => 3,
            'checklist' => 'သတ်မှတ်ဝန်ဆောင်ခသွင်းထားပြီးဖြစ်ပါသည်။',
        ]);

        AppTypeChecklist::create([
            'applicationType_id' => 3,
            'checklist' => 'Form 6 လျှောက်ထားပြီး ဖြစ်ပါသည်။',
        ]);

        AppTypeChecklist::create([
            'applicationType_id' => 3,
            'checklist' => 'ပြည်ပမှတင်သွင်းမည့် စက်ပစ္စည်း၊လုပ်ငန်းသုံးပစ္စည်း စာရင်း ကိုက်ညီမှုရှိပါသည်။',
        ]);
    }
}
