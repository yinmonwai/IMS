<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\ApprovedProposalRaw;

class ApprovedProposalRawSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        ApprovedProposalRaw::create([
            'user_id' => 6,
            'Description' => 'Raw 1',
            'hsCode_id' => '1',
            'Unit' => 'Kg',
            'UnitPrice' => 480.889,
            'currency_id' => 1,
            'Qty' => 45.56,
            'country_id' => 4,
            'itemType_id' => 1,
            'IsTaxExempted' => 1,
            'rawType_id' => 3,
        ]);

        ApprovedProposalRaw::create([
            'user_id' => 6,
            'Description' => 'Raw 2',
            'hsCode_id' => '3',
            'Unit' => 'Pcs',
            'UnitPrice' => 5000,
            'currency_id' => 1,
            'Qty' => 12.5,
            'country_id' => 5,
            'itemType_id' => 1,
            'IsTaxExempted' => 1,
            'rawType_id' => 1,
        ]);

        ApprovedProposalRaw::create([
            'user_id' => 6,
            'Description' => 'Raw 3',
            'hsCode_id' => '4',
            'Unit' => 'Kg',
            'UnitPrice' => 608.24,
            'currency_id' => 1,
            'Qty' => 122.56,
            'country_id' => 14,
            'itemType_id' => 1,
            'IsTaxExempted' => 1,
            'rawType_id' => 2,
        ]);


        ApprovedProposalRaw::create([
            'user_id' => 6,
            'Description' => 'Raw 4',
            'hsCode_id' => '2',
            'Unit' => 'Kg',
            'UnitPrice' => 480.889,
            'currency_id' => 1,
            'Qty' => 45.56,
            'country_id' => 16,
            'itemType_id' => 1,
            'IsTaxExempted' => 1,
            'rawType_id' => 1,
        ]);

        ApprovedProposalRaw::create([
            'user_id' => 6,
            'Description' => 'Raw 5',
            'hsCode_id' => '1',
            'Unit' => 'Pcs',
            'UnitPrice' => 9000.2345,
            'currency_id' => 1,
            'Qty' => 114.68,
            'country_id' => 1,
            'itemType_id' => 1,
            'IsTaxExempted' => 1,
            'rawType_id' => 1,
        ]);

        ApprovedProposalRaw::create([
            'user_id' => 6,
            'Description' => 'Raw 6',
            'hsCode_id' => '1',
            'Unit' => 'Kg',
            'UnitPrice' => 480.889,
            'currency_id' => 1,
            'Qty' => 45.56,
            'country_id' => 4,
            'itemType_id' => 1,
            'IsTaxExempted' => 1,
            'rawType_id' => 2,
        ]);

        ApprovedProposalRaw::create([
            'user_id' => 6,
            'Description' => 'Raw 7',
            'hsCode_id' => '2',
            'Unit' => 'Pcs',
            'UnitPrice' => 42424,
            'currency_id' => 1,
            'Qty' => 21,
            'country_id' => 4,
            'itemType_id' => 1,
            'IsTaxExempted' => 1,
            'rawType_id' => 2,
        ]);

        ApprovedProposalRaw::create([
            'user_id' => 6,
            'Description' => 'Raw 8',
            'hsCode_id' => '1',
            'Unit' => 'Kg',
            'UnitPrice' => 5675.649,
            'currency_id' => 1,
            'Qty' => 200.55,
            'country_id' => 8,
            'itemType_id' => 1,
            'IsTaxExempted' => 1,
            'rawType_id' => 2,
        ]);

        ApprovedProposalRaw::create([
            'user_id' => 6,
            'Description' => 'Test',
            'hsCode_id' => '1',
            'Unit' => 'Kg',
            'UnitPrice' => 480.889,
            'currency_id' => 1,
            'Qty' => 45.56,
            'country_id' => 4,
            'itemType_id' => 1,
            'IsTaxExempted' => 0,
            'rawType_id' => 3,
        ]);

        ApprovedProposalRaw::create([
            'user_id' => 6,
            'Description' => 'Test 1',
            'hsCode_id' => '4',
            'Unit' => 'Kg',
            'UnitPrice' => 60849,
            'currency_id' => 1,
            'Qty' => 45.56,
            'country_id' => 4,
            'itemType_id' => 1,
            'IsTaxExempted' => 0,
            'rawType_id' => 1,
        ]);
    }
}
