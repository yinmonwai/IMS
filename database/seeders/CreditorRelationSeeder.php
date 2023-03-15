<?php

namespace Database\Seeders;
use App\Models\CreditorRelation;
use Illuminate\Database\Seeder;

class CreditorRelationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        CreditorRelation::truncate();
        CreditorRelation::create([
            'creditor_relation_en' => 'Parent Company',
            'creditor_relation_mm' => 'Parent Company',
        ]);
        CreditorRelation::create([
            'creditor_relation_en' => 'Child Company',
            'creditor_relation_mm' => 'Child Company',
        ]);
        CreditorRelation::create([
            'creditor_relation_en' => 'Fellow Company',
            'creditor_relation_mm' => 'Fellow Company',
        ]);
        CreditorRelation::create([
            'creditor_relation_en' => 'Unrelated',
            'creditor_relation_mm' => 'Unrelated',
        ]);
    }
}
