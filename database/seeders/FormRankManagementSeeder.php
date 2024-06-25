<?php

namespace Database\Seeders;

use App\Models\FormRankManagement;
use App\Models\Rank;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;

class FormRankManagementSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Schema::disableForeignKeyConstraints();
        FormRankManagement::truncate();
        Schema::enableForeignKeyConstraints();

        $ranks = Rank::whereNotIn('id', [1, 9])->get();
        foreach ($ranks as $rank) {
            FormRankManagement::create([
                'rank_id' => $rank->id,
            ]);
        }

    }
}
