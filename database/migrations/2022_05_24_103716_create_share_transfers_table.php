<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateShareTransfersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('share_transfers', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('applicationHead_id')->nullable();
            $table->text('type')->nullable();
            $table->text('name')->nullable();
            $table->unsignedBigInteger('nationality_id')->nullable();
            $table->unsignedBigInteger('country_id')->nullable();
            $table->text('passport')->nullable();
            $table->text('CompanyName')->nullable();
            $table->text('CompanyRegistrationNo')->nullable();
            $table->date('CompanyRegistrationDate')->nullable();
            $table->text('GovernmentName')->nullable();
            $table->text('GovernmentAddress')->nullable();
            $table->integer('qty')->nullable();
            $table->double('rate')->nullable();
            $table->double('ratio')->nullable();
            $table->double('total')->nullable();
            $table->unsignedBigInteger('currency_id')->nullable();
            $table->unsignedBigInteger('user_id')->nullable();
            $table->enum('check', [0, 1]);
            $table->enum('finish', ['no', 'yes']);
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
        Schema::dropIfExists('share_transfers');
    }
}
