<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddReinvestTextToAppDetailReinvestmentAmountsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('app_detail_reinvestment_amounts', function (Blueprint $table) {
            $table->string('reinvest_tax_exempt')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('app_detail_reinvestment_amounts', function (Blueprint $table) {
            $table->dropColumn('reinvest_tax_exempt');
        });
    }
}
