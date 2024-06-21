<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ChangeTotalInvestProposalColumnTypeFromProposalCapitalsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('proposal_capitals', function (Blueprint $table) {
            $table->string('TotalProposalInvestmentAmount')->change();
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
            $table->double('TotalProposalInvestmentAmount')->change();
        });
    }
}
