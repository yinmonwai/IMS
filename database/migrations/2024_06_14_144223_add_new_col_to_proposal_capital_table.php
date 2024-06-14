<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddNewColToProposalCapitalTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('proposal_capitals', function (Blueprint $table) {
            $table->double('TotalProposalInvestmentAmount')->nullable();
            $table->unsignedBigInteger('total_proposal_currency_id')->nullable();
            $table->foreign('total_proposal_currency_id')->references('id')->on('currencies');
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
            $table->dropColumn('TotalProposalInvestmentAmount');
            $table->dropForeign(['total_proposal_currency_id']);
            $table->dropColumn('total_proposal_currency_id');
        });
    }
}
