<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateProposalLandAreasTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('proposal_land_areas', function (Blueprint $table) {
            $table->id();
            $table->text('landAreaAcres')->nullable();
            $table->text('landType')->nullable();
            $table->text('leasePriceOneYear')->nullable();
            $table->text('leasePriceOneMonth')->nullable();
            $table->text('paymentType')->nullable();
            $table->integer('currency_id')->nullable();
            $table->unsignedBigInteger('information')->nullable();

            $table->unsignedBigInteger('user_id')->nullable();
            $table->unsignedBigInteger('profile_id')->nullable();
            $table->unsignedBigInteger('proposal_land_id')->nullable();
            
            // $table->foreign('proposal_land_id')->references('id')->on('proposal_lands');
            $table->foreign('user_id')->references('id')->on('users');
            $table->foreign('profile_id')->references('id')->on('profiles');
            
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
        Schema::dropIfExists('proposal_land_areas');
    }
}
