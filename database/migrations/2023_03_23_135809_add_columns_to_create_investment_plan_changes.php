<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColumnsToCreateInvestmentPlanChanges extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('investment_plan_changes', function (Blueprint $table) {
            $table->double('totalUSD')->nullable();
            $table->double('totalMMK')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('investment_plan_changes', function (Blueprint $table) {
            $table->dropColumn('totalUSD');
            $table->dropColumn('totalMMK');
        });
    }
}
