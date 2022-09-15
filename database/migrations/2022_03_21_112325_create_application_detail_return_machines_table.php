<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateApplicationDetailReturnMachinesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('application_detail_return_machines', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('applicationHead_id');
            $table->unsignedBigInteger('invoice_machine_id');
            $table->unsignedBigInteger('user_id');
            $table->string('status_id');
            $table->unsignedBigInteger('proposal_machine_id')->nullable();
            $table->double('ReturnQty')->nullable();
            $table->double('ReturnPrice')->nullable();
            $table->double('ReturnAmount')->nullable();
            $table->text('LetterNo')->nullable();
            $table->text('InvoiceNo')->nullable();
            $table->text('SerialNo')->nullable();
            
            $table->foreign('applicationHead_id')->references('id')->on('application_heads');
            $table->foreign('user_id')->references('id')->on('users');
            $table->foreign('proposal_machine_id')->references('id')->on('approved_proposal_machines');
            $table->foreign('invoice_machine_id')->references('id')->on('application_detail_machines');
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
        Schema::dropIfExists('application_detail_return_machines');
    }
}
