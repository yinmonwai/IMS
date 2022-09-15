<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\ApprovedProposalMachine;

class ApprovedProposalMachinesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        ApprovedProposalMachine::create([
            'user_id' => 6,
            'Description' => 'Product 1',
            'hsCode_id' => '1',
            'Unit' => 'Kg',
            'UnitPrice' => 480,
            'currency_id' => 1,
            'Qty' => 45,
            'country_id' => 4,
            'itemType_id' => 1,
            'IsTaxExempted' => 1,
            'machineType_id' => 3,
        ]);
        
        ApprovedProposalMachine::create([
            'user_id' => 6,
            'Description' => 'Product 2',
            'hsCode_id' => '3',
            'Unit' => 'Pcs',
            'UnitPrice' => 24,
            'currency_id' => 1,
            'Qty' => 5,
            'country_id' => 1,
            'itemType_id' => 1,
            'IsTaxExempted' => 1,
            'machineType_id' => 2,
        ]);

        ApprovedProposalMachine::create([
            'user_id' => 6,
            'Description' => 'Product 3',
            'hsCode_id' => '2',
            'Unit' => 'Kg',
            'UnitPrice' => 42,
            'currency_id' => 2,
            'Qty' => 45,
            'country_id' => 4,
            'itemType_id' => 2,
            'IsTaxExempted' => 1,
            'machineType_id' => 3,
        ]);

        ApprovedProposalMachine::create([
            'user_id' => 6,
            'Description' => 'Product 4',
            'hsCode_id' => '2',
            'Unit' => 'Kg',
            'UnitPrice' => 50,
            'currency_id' => 1,
            'Qty' => 20,
            'country_id' => 8,
            'itemType_id' => 1,
            'IsTaxExempted' => 1,
            'machineType_id' => 2,
        ]);

        ApprovedProposalMachine::create([
            'user_id' => 6,
            'Description' => 'Product 5',
            'hsCode_id' => '4',
            'Unit' => 'Kg',
            'UnitPrice' => 90,
            'currency_id' => 2,
            'Qty' => 4,
            'country_id' => 8,
            'itemType_id' => 1,
            'IsTaxExempted' => 1,
            'machineType_id' => 1,
        ]);

        ApprovedProposalMachine::create([
            'user_id' => 6,
            'Description' => 'Product 6',
            'hsCode_id' => '3',
            'Unit' => 'Kg',
            'UnitPrice' => 55,
            'currency_id' => 2,
            'Qty' => 10,
            'country_id' => 4,
            'itemType_id' => 2,
            'IsTaxExempted' => 1,
            'machineType_id' => 3,
        ]);

        ApprovedProposalMachine::create([
            'user_id' => 6,
            'Description' => 'Product 7',
            'hsCode_id' => '5',
            'Unit' => 'Pcs',
            'UnitPrice' => 200,
            'currency_id' => 2,
            'Qty' => 45,
            'country_id' => 4,
            'itemType_id' => 2,
            'IsTaxExempted' => 1,
            'machineType_id' => 3,
        ]);

        ApprovedProposalMachine::create([
            'user_id' => 6,
            'Description' => 'Product 8',
            'hsCode_id' => '1',
            'Unit' => 'Kg',
            'UnitPrice' => 42,
            'currency_id' => 1,
            'Qty' => 45,
            'country_id' => 4,
            'itemType_id' => 1,
            'IsTaxExempted' => 1,
            'machineType_id' => 1,
        ]);

        ApprovedProposalMachine::create([
            'user_id' => 6,
            'Description' => 'Product 9',
            'hsCode_id' => '2',
            'Unit' => 'Pcs',
            'UnitPrice' => 50,
            'currency_id' => 2,
            'Qty' => 2,
            'country_id' => 12,
            'itemType_id' => 2,
            'IsTaxExempted' => 1,
            'machineType_id' => 1,
        ]);

        ApprovedProposalMachine::create([
            'user_id' => 6,
            'Description' => 'Product 10',
            'hsCode_id' => '1',
            'Unit' => 'Pcs',
            'UnitPrice' => 400,
            'currency_id' => 1,
            'Qty' => 10,
            'country_id' => 4,
            'itemType_id' => 1,
            'IsTaxExempted' => 1,
            'machineType_id' => 3,
        ]);

        ApprovedProposalMachine::create([
            'user_id' => 6,
            'Description' => 'Product 11',
            'hsCode_id' => '3',
            'Unit' => 'Kg',
            'UnitPrice' => 42,
            'currency_id' => 1,
            'Qty' => 45,
            'country_id' => 4,
            'itemType_id' => 1,
            'IsTaxExempted' => 0,
            'machineType_id' => 3,
        ]);

        ApprovedProposalMachine::create([
            'user_id' => 6,
            'Description' => 'Product 12',
            'hsCode_id' => '4',
            'Unit' => 'Kg',
            'UnitPrice' => 50,
            'currency_id' => 1,
            'Qty' => 20,
            'country_id' => 8,
            'itemType_id' => 1,
            'IsTaxExempted' => 1,
            'machineType_id' => 2,
        ]);

        ApprovedProposalMachine::create([
            'user_id' => 6,
            'Description' => 'Product 13',
            'hsCode_id' => '1',
            'Unit' => 'Kg',
            'UnitPrice' => 80,
            'currency_id' => 1,
            'Qty' => 25,
            'country_id' => 4,
            'itemType_id' => 1,
            'IsTaxExempted' => 1,
            'machineType_id' => 3,
        ]);

        ApprovedProposalMachine::create([
            'user_id' => 6,
            'Description' => 'Product 14',
            'hsCode_id' => '5',
            'Unit' => 'Kg',
            'UnitPrice' => 90,
            'currency_id' => 1,
            'Qty' => 4,
            'country_id' => 8,
            'itemType_id' => 1,
            'IsTaxExempted' => 1,
            'machineType_id' => 1,
        ]);

        ApprovedProposalMachine::create([
            'user_id' => 6,
            'Description' => 'Product 15',
            'hsCode_id' => '4',
            'Unit' => 'Pcs',
            'UnitPrice' => 600,
            'currency_id' => 1,
            'Qty' => 45,
            'country_id' => 4,
            'itemType_id' => 1,
            'IsTaxExempted' => 1,
            'machineType_id' => 3,
        ]);

    }
}
