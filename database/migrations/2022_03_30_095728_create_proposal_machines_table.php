<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateProposalMachinesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('proposal_machines', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('profile_id')->nullable();
            $table->unsignedBigInteger('status_id')->nullable();
            $table->text('Description')->nullable();
            $table->integer('proposalHsCode_id')->nullable();
            $table->integer('firstHsCode_id')->nullable();
            $table->integer('hsCode_id')->nullable();
            $table->string('Unit');
            $table->double('UnitPrice');
            $table->integer('currency_id')->nullable();
            $table->double('ExchangeRate')->nullable();
            $table->double('Qty');
            $table->double('TotalPrice')->nullable();
            $table->integer('country_id')->nullable();
            $table->integer('itemType_id');
            $table->integer('IsTaxExempted');
            $table->integer('IsTaxExemptedCO')->nullable();
            $table->integer('machineType_id')->nullable();
            
            $table->foreign('user_id')->references('id')->on('users');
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
        Schema::dropIfExists('proposal_machines');
    }
}
