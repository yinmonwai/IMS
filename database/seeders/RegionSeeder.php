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

        $csv = file(__DIR__.'/regions.csv');
        $data = [];
        foreach ($csv as $line) {
            $data[] = str_getcsv($line);
        }
        array_shift($data);

        $keyed_zones = json_decode(file_get_contents(__DIR__.'/business_zones.json'));

        DB::transaction(function () use ($data, $keyed_zones) {
            foreach ($data as $key => [, $region_name, $district_name, $township_name]) {
                printf("seed: %s\n", implode(' | ', [$key, $region_name, $district_name, $township_name]));
                $region = Region::firstOrCreate(
                    ['RegionName' => '[en] '.$region_name],
                    ['RegionNameMM' => $region_name],
                );
                foreach ($keyed_zones?->$region_name ?? [] as $zone) {
                    $region->business_zones()->firstOrCreate(
                        ['name' => $zone->name],
                        ['nameMM' => $zone->nameMM],
                    );
                }
                $district = $region->districts()->firstOrCreate(
                    ['DistrictName' => '[en] '.$district_name],
                    ['DistrictNameMM' => $district_name],
                );
                $district->townships()->firstOrCreate(
                    ['TownshipName' => $township_name],
                    ['TownshipNameEN' => '[en] '.$township_name],
                );
            }
            $township = Township::firstWhere('TownshipName', 'ပုသိမ်');
            $township && Subtownship::factory()->for($township)->createMany([
                [
                    'subtownship_name' => 'Shwe Thaung Yan',
                    'subtownship_name_mm' => 'ရွှေသောင်ယံ',
                ], [
                    'subtownship_name' => 'Ngwe Thaung Yan',
                    'subtownship_name_mm' => 'ငွေသောင်ယံ',
                ],
            ]);
        });
    }
}
