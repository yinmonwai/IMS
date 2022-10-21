<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Rank;

class RankSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Rank::create([
            'RankName' => 'SuperAdmin',
            'RankNameMM' => 'SuperAdmin'
        ]);

        Rank::create([
            'RankName' => 'SO',
            'RankNameMM' => 'တာဝန်ခံ'
        ]);

        Rank::create([
            'RankName' => 'DSO',
            'RankNameMM' => 'တာဝန်ခံ'
        ]);

        Rank::create([
            'RankName' => 'AD',
            'RankNameMM' => 'လက်ထောက်ညွှန်ကြားရေးမှူး'
        ]);

        Rank::create([
            'RankName' => 'DD',
            'RankNameMM' => 'ဒုတိယညွှန်ကြားရေးမှူး'
        ]);

        Rank::create([
            'RankName' => 'Director',
            'RankNameMM' => 'ညွှန်ကြားရေးမှူး'
        ]);

        Rank::create([
            'RankName' => 'DDG',
            'RankNameMM' => 'ဒု-ညွှန်ချုပ်'
        ]);

        Rank::create([
            'RankName' => 'DG',
            'RankNameMM' => 'ညွှန်ချုပ်'
        ]);         
    }
}
