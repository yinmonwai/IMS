<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateForeignCurrencyTransfersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('foreign_currency_transfers', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('applicationHead_id')->nullable();
            $table->unsignedBigInteger('currency_id');
            $table->double('bankBalance');
            $table->date('commercialDate')->nullable();
            $table->text('incomeSource')->nullable();
            $table->text('operationPeriod')->nullable();
            $table->text('repatriationPeriod')->nullable();
            $table->text('repatriationFrequency')->nullable();
            $table->text('bod_accept')->nullable();
            $table->foreign('applicationHead_id')->references('id')->on('application_heads');
            $table->foreign('currency_id')->references('id')->on('currencies');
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
        Schema::dropIfExists('foreign_currency_transfers');
    }
}
