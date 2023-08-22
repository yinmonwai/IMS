<?php

namespace Database\Seeders;

use App\Models\BusinessSector;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class BusinessSectorSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Schema::disableForeignKeyConstraints();
        // BusinessSector::truncate();
        // Schema::enableForeignKeyConstraints();

        // DB::table('business_sectors')->update(['nameMM' => DB::raw('name')]);

        // BusinessSector::create([
        //     'name' => 'Construction',
        //     'nameMM' => 'ဆောက်လုပ်ရေး ကဏ္ဍ',
        // ]);

        // BusinessSector::create([
        //     'name' => 'Manufacturing',
        //     'nameMM' => 'စက်မှုကဏ္ဍ',
        // ]);

        // BusinessSector::create([
        //     'name' => 'Mining',
        //     'nameMM' => 'သတ္တုတူးဖော်ရေးကဏ္ဍ',
        // ]);

        // BusinessSector::create([
        //     'name' => 'Hotel and Tourism',
        //     'nameMM' => 'ဟိုတယ်နှင့်ခရီးသွားကဏ္ဍ',
        // ]);

        // BusinessSector::create([
        //     'name' => 'Agriculture',
        //     'nameMM' => 'စိုက်ပျိုးရေးကဏ္ဍ',
        // ]);

        // BusinessSector::create([
        //     'name' => 'Livestock &amp; Fisheries',
        //     'nameMM' => 'မွေးမြူရေးနှင့် ရေလုပ်ငန်းကဏ္ဍ',
        // ]);

        // BusinessSector::create([
        //     'name' => 'Real Estate',
        //     'nameMM' => 'အိမ်ရာအဆောက်အအုံတည်ဆောက်ဖွံ့ဖြိုးမှုကဏ္ဍ',
        // ]);

        // BusinessSector::create([
        //     'name' => 'Power',
        //     'nameMM' => 'လျှပ်စစ်ဓာတ်အားကဏ္ဍ',
        // ]);

        // BusinessSector::create([
        //     'name' => 'Transport & Communication',
        //     'nameMM' => 'ပို့ဆောင်ရေးနှင့်ဆက်သွယ်ရေးကဏ္ဍ',
        // ]);

        // BusinessSector::create([
        //     'name' => 'Oil and Gas',
        //     'nameMM' => 'ရေနံနှင့်သဘာဝဓာတ်ငွေ့ကဏ္ဍ',
        // ]);

        // BusinessSector::create([
        //     'name' => 'Industrial Estate',
        //     'nameMM' => 'စက်မှုဇုန် တည်ဆောက်မှုကဏ္ဍ',
        // ]);

        BusinessSector::create([
            'name'  => 'Education Services',
            'nameMM' => 'ပညာရေးဝန်ဆောင်မှုကဏ္ဍ',
        ]);

        // BusinessSector::create([
        //     'name' => 'Other Services',
        //     'nameMM' => 'အခြားဝန်ဆောင်မှုကဏ္ဍ',
        // ]);
    }
}
