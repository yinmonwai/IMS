<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddTotalForeignMachinesWtaxToApprovedProposalMachinesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('approved_proposal_machines', function (Blueprint $table) {
            $table->double('total_foreign_wtax_machines')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('approved_proposal_machines', function (Blueprint $table) {
            $table->dropColumn('total_foreign_wtax_machines');
        });
    }
}
