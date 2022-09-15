<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateQuarterlyPeriodCapitalInCashesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('quarterly_period_capital_in_cashes', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('quarterly_report_id')->nullable();
            $table->unsignedBigInteger('profile_id');
            $table->unsignedBigInteger('quarterly_share_id');
            $table->unsignedBigInteger('currency_id');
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
            $table->foreign('quarterly_report_id')->references('id')->on('quarterly_period_reports');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('quarterly_period_capital_in_cashes');
    }
}
