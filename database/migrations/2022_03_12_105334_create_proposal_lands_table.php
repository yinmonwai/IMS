<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateProposalLandsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('proposal_lands', function (Blueprint $table) {
            $table->id();
            $table->date('leaseStartDate')->nullable();
            $table->date('leaseEndDate')->nullable();
            $table->text('leasePeriod')->nullable();
            $table->string('OwnerType')->nullable();
            $table->text('Name')->nullable();
            $table->text('NRC')->nullable();
            $table->text('phone')->nullable();
            $table->text('email')->nullable();
            $table->text('CompanyName')->nullable();
            $table->text('CompanyRegistrationNo')->nullable();
            $table->text('GovernmentName')->nullable();
            $table->text('Address')->nullable();
            $table->text('ContactName')->nullable();
            $table->text('ContactPosition')->nullable();
            $table->text('ContactPhone')->nullable();
            $table->text('ContactEmail')->nullable();
            $table->unsignedBigInteger('region_id')->nullable();
            $table->unsignedBigInteger('district_id')->nullable();
            $table->unsignedBigInteger('township_id')->nullable();
            $table->text('ward')->nullable();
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
        Schema::dropIfExists('proposal_lands');
    }
}
