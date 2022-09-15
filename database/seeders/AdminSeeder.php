<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Admin;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Admin::create([
            'UserID' => 'admin',
            'UserName' => 'admin',
            'password' => bcrypt('admin'),
            'status' => '1',
            'rank_id' => '1',
            'section_id' => '1',
        ]);

        Admin::create([
            'UserID' => 'hhl',
            'UserName' => 'Htet Htet',
            'password' => bcrypt('123'),
            'status' => '1',
            'rank_id' => '3',
            'section_id' => '1',
        ]);

        Admin::create([
            'UserID' => 'ssw',
            'UserName' => 'Swe Swe Win',
            'password' => bcrypt('123'),
            'status' => '1',
            'rank_id' => '4',
            'section_id' => '1',
        ]);

        Admin::create([
            'UserID' => 'mta',
            'UserName' => 'May Thu Aung',
            'password' => bcrypt('123'),
            'status' => '1',
            'rank_id' => '2',
            'section_id' => '1',
        ]);

        Admin::create([
            'UserID' => 'mmo',
            'UserName' => 'Myo Min Oo',
            'password' => bcrypt('123'),
            'status' => '1',
            'rank_id' => '2',
            'section_id' => '1',
        ]);

        Admin::create([
            'UserID' => 'ttw',
            'UserName' => 'Thaw Tar Win',
            'password' => bcrypt('123'),
            'status' => '1',
            'rank_id' => '5',
            'section_id' => '1',
        ]);
    }
}
