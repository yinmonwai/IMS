<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddNewColumnsToOtherProposalCapitalsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('other_proposal_capitals', function (Blueprint $table) {
            $table->double('localOtherUSD')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('other_proposal_capitals', function (Blueprint $table) {
            $table->dropColumn('localOtherUSD');
        });
    }
}
