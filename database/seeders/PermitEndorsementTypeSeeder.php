<?php

namespace Database\Seeders;

use App\Models\PermitEndorsementType;
use Illuminate\Database\Seeder;

class PermitEndorsementTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        /*
            id: 18,
            nameMM: "အခြားဌာန",
            nameENG: "Other",
            type: "အခြားကော်မတီ",
        */
        PermitEndorsementType::where('id', 18)->delete();
    }
}
