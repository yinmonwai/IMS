<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColumnToIncreaseInvPeriodAmendHistoriesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('increase_inv_period_amend_histories', function (Blueprint $table) {
            $table->text('InvestmentPeriodEN')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('increase_inv_period_amend_histories', function (Blueprint $table) {
            $table->dropColumn('InvestmentPeriodEN');
        });
    }
}
