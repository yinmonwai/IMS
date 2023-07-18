<?php

namespace Database\Seeders;

use App\Models\EducationBackground;
use Illuminate\Database\Seeder;

class EducationBackgroundSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $types = [
            ['id' => 1, 'edubackground' => 'Ph.D'],
            ['id' => 2, 'edubackground' => 'Master'],
            ['id' => 3, 'edubackground' => 'Bachelor'],
            ['id' => 4, 'edubackground' => 'Diploma'],
            ['id' => 5, 'edubackground' => 'Certificate'],
        ];
        foreach ($types as $type) {
            EducationBackground::create($type);
        }
    }
}
