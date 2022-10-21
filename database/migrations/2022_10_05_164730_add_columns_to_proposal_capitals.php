<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColumnsToProposalCapitals extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('proposal_capitals', function (Blueprint $table) {
            $table->string('TotalInvestmentAmount')->nullable();
            $table->integer('total_currency_id')->nullable();
            $table->integer('foreign_currency_id')->nullable();
            $table->string('LocalCapitalAmount')->nullable();
            $table->integer('local_currency_id')->nullable();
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
        Schema::table('proposal_capitals', function (Blueprint $table) {
            $table->dropColumn('TotalInvestmentAmount');
            $table->dropColumn('total_currency_id');
            $table->dropColumn('foreign_currency_id');
            $table->dropColumn('LocalCapitalAmount');
            $table->dropColumn('local_currency_id');
            $table->dropColumn('totalMMK');
            $table->dropColumn('totalUSD');
        });
    }
}
