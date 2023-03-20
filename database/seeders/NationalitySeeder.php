<?php

namespace Database\Seeders;

use App\Models\Nationality;
use Illuminate\Database\Seeder;

class NationalitySeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $all = getcsv(__DIR__.'/Nationalities.csv');
        foreach ($all as [$result]) {
            Nationality::firstOrCreate(['NationalityName' => $result]);
        }

        Nationality::where('NationalityName', "Batswana")->update(['NationalityName' => 'Botswana']);
        Nationality::where('NationalityName', "Ecuadorian")->update(['NationalityName' =>'Ecuadorean']);
        Nationality::where('NationalityName', "Salvadorian")->update(['NationalityName' => 'Salvadorean']);
        Nationality::where('NationalityName', "New Zealand")->update(['NationalityName' => 'New Zealander']);
        Nationality::where('NationalityName', "Saudi")->update(['NationalityName' => 'Saudi Arabian']);
        Nationality::where('NationalityName', "Korean")->update(['NationalityName' => 'South Korean']);
        Nationality::where('NationalityName', "Myanmar")->update(['NationalityName' => 'Burmese']);
    }
}
