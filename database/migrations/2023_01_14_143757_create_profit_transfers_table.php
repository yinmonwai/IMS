<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateProfitTransfersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('profit_transfers', function (Blueprint $table) {
            $table->id();
            $table->string('transfer_year');
            $table->integer('transfer_amount');
            $table->foreignId('currency_id')->references('id')->on('currencies');
            $table->string('transfree_name');
            $table->foreignId('country_id')->references('id')->on('countries');
            $table->foreignId('profile_id')->references('id')->on('profiles');
            $table->foreignId('user_id')->references('id')->on('users');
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
        Schema::dropIfExists('profit_transfers');
    }
}
