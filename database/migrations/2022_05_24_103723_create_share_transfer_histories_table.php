<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateShareTransferHistoriesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('share_transfer_histories', function (Blueprint $table) {
            $table->id();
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
            $table->text('qty')->nullable();
            $table->double('rate')->nullable();
            $table->double('ratio')->nullable();
            $table->double('total')->nullable();
            $table->unsignedBigInteger('currency_id')->nullable();
            $table->unsignedBigInteger('applicationHead_id')->nullable();
            $table->unsignedBigInteger('profile_id')->nullable();
            $table->foreign('profile_id')->references('id')->on('profiles');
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
        Schema::dropIfExists('share_transfer_histories');
    }
}
