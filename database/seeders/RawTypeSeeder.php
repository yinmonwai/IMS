<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\RawType;

class RawTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        RawType::create([
            'name' => 'Direct Raw',
        ]);

        RawType::create([
            'name' => 'In-Direct Raw',
        ]);

        RawType::create([
            'name' => 'Packaging Raw',
        ]);
    }
}
