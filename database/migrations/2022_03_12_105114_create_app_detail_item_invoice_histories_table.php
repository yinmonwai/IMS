<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAppDetailItemInvoiceHistoriesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('app_detail_item_invoice_histories', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('applicationHead_id');
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('proposal_machine_id')->nullable();
            $table->unsignedBigInteger('proposal_raw_id')->nullable();
            $table->integer('ApplyTimes');
            $table->string('status_id');  
            $table->double('ImportQty')->nullable();
            $table->double('ImportPrice')->nullable();
            $table->double('ImportAmount')->nullable();
            $table->foreign('applicationHead_id')->references('id')->on('application_heads');
            $table->foreign('user_id')->references('id')->on('users');
            $table->foreign('proposal_machine_id')->references('id')->on('approved_proposal_machines');
            $table->foreign('proposal_raw_id')->references('id')->on('approved_proposal_raws');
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
        Schema::dropIfExists('app_detail_item_invoice_histories');
    }
}
