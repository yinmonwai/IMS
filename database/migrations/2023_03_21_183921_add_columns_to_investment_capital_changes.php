<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColumnsToInvestmentCapitalChanges extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('investment_capital_changes', function (Blueprint $table) {
            $table->double('totalMMK')->nullable();
            $table->double('totalUSD')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('investment_capital_changes', function (Blueprint $table) {
            $table->dropColumn('totalMMK');
            $table->dropColumn('totalUSD');
        });
    }
}
