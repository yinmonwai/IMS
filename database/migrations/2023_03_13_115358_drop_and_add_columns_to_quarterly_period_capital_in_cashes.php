<?php

use App\Models\LoanInformation;
use App\Models\Shareholder;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class DropAndAddColumnsToQuarterlyPeriodCapitalInCashes extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('quarterly_period_capital_in_cashes', function (Blueprint $table) {

            //dropping previous columns
            $table->dropColumn('quarterly_share_id');
            $table->dropColumn('capitalLastQuarter');
            $table->dropColumn('nonCapitalLastQuarter');
            $table->dropColumn('retainLastQuarter');
            $table->dropColumn('reserveLastQuarter');
            $table->dropColumn('totalEquityLastQuarter');
            $table->dropColumn('capital');
            $table->dropColumn('nonCapital');
            $table->dropColumn('retain');
            $table->dropColumn('reserve');
            $table->dropColumn('equity');
            $table->dropColumn('totalCapital');
            $table->dropColumn('totalNonCapital');
            $table->dropColumn('totalRetain');
            $table->dropColumn('totalReserve');
            $table->dropColumn('totalEquity');

            //adding new columns
            $table->double('beginningStock')->nullable();
            $table->double('increaseInInvestment')->nullable();
            $table->foreignIdFor(Shareholder::class);
            $table->double('decreaseInInvestment')->nullable();
            $table->double('endingStock')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('quarterly_period_capital_in_cashes', function (Blueprint $table) {

            //dropping new columns
            $table->dropColumn('shareholder_id');
            $table->dropColumn('beginningStock');
            $table->dropColumn('increaseInInvestment');
            $table->dropColumn('decreaseInInvestment');
            $table->dropColumn('endingStock');

            //adding old columns
            $table->unsignedBigInteger('quarterly_share_id');
            $table->double('capitalLastQuarter')->nullable();
            $table->double('nonCapitalLastQuarter')->nullable();
            $table->double('retainLastQuarter')->nullable();
            $table->double('reserveLastQuarter')->nullable();
            $table->double('totalEquityLastQuarter')->nullable();
            $table->double('capital')->nullable();
            $table->double('nonCapital')->nullable();
            $table->double('retain')->nullable();
            $table->double('reserve')->nullable();
            $table->double('equity')->nullable();
            $table->double('totalCapital')->nullable();
            $table->double('totalNonCapital')->nullable();
            $table->double('totalRetain')->nullable();
            $table->double('totalReserve')->nullable();
            $table->double('totalEquity')->nullable();
        });
    }
}
