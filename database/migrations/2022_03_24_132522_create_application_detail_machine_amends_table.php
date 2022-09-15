<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateApplicationDetailMachineAmendsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('application_detail_machine_amends', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('applicationHead_id')->nullable();
            $table->integer('IsActive')->nullable();
            $table->integer('IsEdit')->nullable();
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('proposal_id')->nullable();
            $table->unsignedBigInteger('status_id')->nullable();
            $table->text('Description')->nullable();
            $table->integer('proposalHsCode_id')->nullable();
            $table->integer('firstHsCode_id')->nullable();
            $table->integer('hsCode_id')->nullable();
            $table->string('Unit')->nullable();
            $table->double('UnitPrice')->nullable();
            $table->double('Qty')->nullable();
            $table->double('TotalPrice')->nullable();
            $table->integer('country_id')->nullable();
            $table->integer('currency_id')->nullable();
            $table->integer('itemType_id');
            $table->integer('machineType_id')->nullable();
            $table->integer('IsTaxExempted');
            $table->double('AppliedQty')->nullable();
            $table->double('AppliedAmount')->nullable();
            $table->double('ReturnedQty')->nullable();
            $table->double('ReturnedAmt')->nullable();
            $table->double('ApplyingQty')->nullable();
            $table->double('ApplyingAmount')->nullable();
            $table->double('BalanceQty')->nullable();
            $table->double('BalanceAmt')->nullable();
            $table->integer('IsProposal')->nullable();
            $table->integer('IsAmendProposal')->nullable();
            $table->foreign('user_id')->references('id')->on('users');
            $table->foreign('applicationHead_id')->references('id')->on('application_heads');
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
        Schema::dropIfExists('application_detail_machine_amends');
    }
}
