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

        $all = getcsv(__DIR__.'/regions.csv');
        array_shift($all);
        $get = fn ($n) => collect(getcsv(__DIR__.'/'.$n.'_translation.csv'))->mapWithKeys(fn ($v) => [$v[0] => $v[1]]);
        $translations = collect(['regions', 'districts', 'townships', 'subtownships'])->mapWithKeys(fn ($n) => [$n => $get($n)]);
        $t = fn ($k, $r) => Str::of($translations->get($r)->get($k))->trim() ?? $k;

        $keyed_zones = json_decode(file_get_contents(__DIR__.'/business_zones.json'));

        DB::transaction(function () use ($all, $keyed_zones, $t) {
            foreach ($all as $key => [, $region_name, $district_name, $township_name, $subtownship_name]) {
                printf("seed: %s\n", implode(' | ', [$key, $region_name, $district_name, $township_name, $subtownship_name]));

                if (! $region_name) {
                    continue;
                }
                $region = Region::updateOrCreate(
                    ['RegionNameMM' => $region_name],
                    ['RegionName' => $t($region_name, 'regions')],
                );

                foreach ($keyed_zones?->$region_name ?? [] as $zone) {
                    $region->business_zones()->updateOrCreate(
                        ['nameMM' => $zone->nameMM],
                        ['name' => $zone->name],
                    );
                }

                if (! $district_name) {
                    continue;
                }
                $district = $region->districts()->updateOrCreate(
                    ['DistrictNameMM' => $district_name],
                    ['DistrictName' => $t($district_name, 'districts')],
                );

                if (! $township_name) {
                    continue;
                }
                $township = $district->townships()->updateOrCreate(
                    ['TownshipName' => $township_name],
                    ['TownshipNameEN' => $t($township_name, 'townships')],
                );

                if (! $subtownship_name) {
                    continue;
                }
                $township->subtownships()->updateOrCreate([
                    'subtownship_name_mm' => $subtownship_name,
                    'subtownship_name' => $t($subtownship_name, 'subtownships'),
                ]);
            }
        });
    }
}
