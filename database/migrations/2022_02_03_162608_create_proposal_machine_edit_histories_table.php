<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateProposalMachineEditHistoriesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('proposal_machine_edit_histories', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('machine_id')->nullable();
            $table->text('Description');
            $table->integer('proposalHsCode_id')->nullable();
            $table->integer('firstHsCode_id')->nullable();
            $table->integer('hsCode_id');
            $table->string('Unit');
            $table->double('UnitPrice');
            $table->integer('currency_id');
            $table->double('Qty');
            $table->integer('country_id');
            $table->integer('itemType_id');
            $table->integer('IsTaxExempted');
            $table->integer('machineType_id')->nullable();
            $table->foreign('machine_id')->references('id')->on('approved_proposal_machines');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('proposal_machine_edit_histories');
    }
}
