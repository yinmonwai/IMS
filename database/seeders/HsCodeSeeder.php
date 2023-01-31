<?php

namespace Database\Seeders;

use App\Models\FirstHsCodeGp;
use App\Models\HsCode;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class HsCodeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $groups = [];
        $codes = [];
        $skip = 2;
        $count = 0;
        if (($handle = fopen(__DIR__ . '/hscodes.csv', 'r')) !== false) {
            while (($row = fgetcsv($handle)) !== false) {
                if ($skip-- > 0) continue;

                $r = array_map(fn ($v) => str_replace('.', '', explode("\n", trim($v))[0]), $row);
                [$wco, $ahtn, $stat, $maccs, $desc] = $r;

                [$wcol, $ahtnl, $statl, $maccsl] = array_map(fn ($v) => strlen($v), $r);


                if ($wcol === 4) {
                    $groups[] = [
                        'name' => $desc,
                        'code' => $wco,
                    ];
                }
                if ($ahtnl) {
                    $codes[] = [
                        'name' => $desc,
                        'code' => $ahtn . ($stat ?? '00'),
                        'group' => substr($ahtn, 0, 4),
                    ];
                }
            }
        }

        $all = [];
        foreach ($codes as $code) {
            $g = $code['group'];
            unset($code['group']);
            $all[$g][] = $code;
        }

        DB::table('sec_hs_code_gps')->truncate();
        DB::table('first_hs_code_gps')->truncate();
        DB::table('hs_codes')->truncate();

        DB::transaction(function () use ($groups, $all) {
            foreach ($groups as $key => $group) {
                $subs = $all[$group['code']];
                print('seed:' . $key . '|' . count($subs) . "\n");
                HsCode::firstOrCreate($group)
                    ->codes()
                    ->createMany($subs);
            }
        });
    }
}
