<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddNewColumnsToProposalCapitalsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('proposal_capitals', function (Blueprint $table) {
            $table->double('localCapitalUSD')->nullable();
            $table->double('localEquityUSD')->nullable();
            $table->double('localLoanUSD')->nullable();
            $table->double('localCashUSD')->nullable();
            $table->double('localMachineUSD')->nullable();
            $table->double('localRawUSD')->nullable();
            $table->double('localConstructionUSD')->nullable();
            $table->double('localVehicleUSD')->nullable();
            $table->double('localBuildingUSD')->nullable();
            $table->double('localFurnitureUSD')->nullable();
            $table->double('localIntellectualUSD')->nullable();
            $table->double('localtotalUSD')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('proposal_capitals', function (Blueprint $table) {
            $table->dropColumn('localCapitalUSD');
            $table->dropColumn('localEquityUSD');
            $table->dropColumn('localLoanUSD');
            $table->dropColumn('localCashUSD');
            $table->dropColumn('localMachineUSD');
            $table->dropColumn('localRawUSD');
            $table->dropColumn('localConstructionUSD');
            $table->dropColumn('localVehicleUSD');
            $table->dropColumn('localBuildingUSD');
            $table->dropColumn('localFurnitureUSD');
            $table->dropColumn('localIntellectualUSD');
            $table->dropColumn('localtotalUSD');
        });
    }
}
