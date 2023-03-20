<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColumnToAppDetailIncreaseInvPeriods extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('app_detail_increase_inv_periods', function (Blueprint $table) {
            $table->integer('ApplyTimes');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('app_detail_increase_inv_periods', function (Blueprint $table) {
            $table->dropColumn('ApplyTimes');
        });
    }
}
