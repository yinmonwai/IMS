<?php

namespace Database\Seeders;

use App\Models\Region;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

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

        $getcsv = function ($f) {
            $csv = file($f);
            $arr = [];
            foreach ($csv as $line) {
                $arr[] = str_getcsv($line);
            }

            return $arr;
        };
        $all = $getcsv(__DIR__.'/regions.csv');
        array_shift($all);
        $translations = collect(['regions', 'districts', 'townships', 'subtownships'])
            ->flatMap(fn ($n) => $getcsv(__DIR__.'/'.$n.'_translation.csv'))
            ->mapWithKeys(fn ($k) => [$k[0] => $k[1]]);
        $t = fn ($k, $r = '') => Str::of($translations->get($k))->remove($r, false)->trim();

        $keyed_zones = json_decode(file_get_contents(__DIR__.'/business_zones.json'));

        DB::transaction(function () use ($all, $keyed_zones, $t) {
            foreach ($all as $key => [, $region_name, $district_name, $township_name, $subtownship_name]) {
                printf("seed: %s\n", implode(' | ', [$key, $region_name, $district_name, $township_name, $subtownship_name]));

                if (! $region_name) {
                    continue;
                }
                $region = Region::firstOrCreate(
                    ['RegionName' => $t($region_name)],
                    ['RegionNameMM' => $region_name],
                );

                foreach ($keyed_zones?->$region_name ?? [] as $zone) {
                    $region->business_zones()->firstOrCreate(
                        ['name' => $zone->name],
                        ['nameMM' => $zone->nameMM],
                    );
                }

                if (! $district_name) {
                    continue;
                }
                $district = $region->districts()->firstOrCreate(
                    ['DistrictName' => $t($district_name, 'district')],
                    ['DistrictNameMM' => $district_name],
                );

                if (! $township_name) {
                    continue;
                }
                $township = $district->townships()->firstOrCreate(
                    ['TownshipName' => $township_name],
                    ['TownshipNameEN' => $t($township_name, 'township')],
                );

                if (! $subtownship_name) {
                    continue;
                }
                $township->subtownships()->firstOrCreate([
                    'subtownship_name' => $t($subtownship_name, 'subtownship'),
                    'subtownship_name_mm' => $subtownship_name,
                ]);
            }
        });
    }
}
