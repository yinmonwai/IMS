<?php

namespace Database\Seeders;

use App\Models\Region;
use App\Models\Subtownship;
use App\Models\Township;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class RegionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Schema::disableForeignKeyConstraints();

        DB::table('business_zones')->truncate();
        DB::table('subtownships')->truncate();
        DB::table('townships')->truncate();
        DB::table('districts')->truncate();
        DB::table('regions')->truncate();
        Schema::enableForeignKeyConstraints();

        DB::transaction(function () {
            $csv = file(__DIR__ . '/regions.csv');
            $data = [];
            foreach ($csv as $line) {
                $data[] = str_getcsv($line);
            }

            $keyed_zones = json_decode(file_get_contents(__DIR__ . '/business_zones.json'));

            array_shift($data);

            foreach ($data as [, $region_name, $district_name, $township_name]) {
                $region = Region::firstOrCreate(['RegionName' => $region_name], ['RegionNameMM' => '']);
                foreach ($keyed_zones?->$region_name ?? [] as $zone) {
                    $region->business_zones()->firstOrCreate(['name' => $zone->name], ['nameMM' => $zone->nameMM]);
                }
                $district = $region->districts()->firstOrCreate(['DistrictName' => $district_name], ['DistrictNameMM' => '']);
                $district->townships()->firstOrCreate(['TownshipName' => $township_name], ['TownshipNameEN' => '']);
            }
            $township = Township::firstWhere('TownshipName', 'ပုသိမ်');
            $township && Subtownship::factory()->count(10)->for($township)->create();
        });
    }
}
