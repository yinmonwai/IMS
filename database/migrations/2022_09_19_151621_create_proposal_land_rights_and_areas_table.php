<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateProposalLandRightsAndAreasTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('proposal_land_rights_and_areas', function (Blueprint $table) {
            $table->id();
            $table->date('leaseStartDate')->nullable();
            $table->date('leaseEndDate')->nullable();
            $table->text('leasePeriod')->nullable();
            $table->unsignedBigInteger('region_id')->nullable();
            $table->unsignedBigInteger('district_id')->nullable();
            $table->unsignedBigInteger('township_id')->nullable();
            $table->text('DetailAddress')->nullable();
            $table->text('businessZone_id')->nullable();
            $table->text('landAreaAcres')->nullable();
            $table->text('landType')->nullable();
            $table->text('leasePriceOneYear')->nullable();
            $table->text('leasePriceOneMonth')->nullable();
            $table->integer('currency_id')->nullable();
            $table->text('rentTypes')->nullable();
            $table->text('otherRental')->nullable();
            $table->unsignedBigInteger('user_id')->nullable();
            $table->unsignedBigInteger('profile_id')->nullable();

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
        Schema::dropIfExists('proposal_land_rights_and_areas');
    }
}
