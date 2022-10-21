<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAppDetailChangeLocationofInvsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('app_detail_change_locationof_invs', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('applicationHead_id')->nullable();
            $table->unsignedBigInteger('user_id')->nullable();
            $table->unsignedBigInteger('land_id')->nullable();
            $table->string('status_id')->nullable();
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
            $table->unsignedBigInteger('businessZone_id')->nullable();
            $table->text('landAreaAcres')->nullable();
            $table->text('landType')->nullable();
            $table->text('leasePriceOneYear')->nullable();
            $table->text('leasePriceOneMonth')->nullable();
            $table->integer('currency_id')->nullable();
            $table->text('rentTypes')->nullable();
            $table->text('otherRental')->nullable();
            
            $table->foreign('applicationHead_id')->references('id')->on('application_heads');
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
        Schema::dropIfExists('app_detail_change_locationof_invs');
    }
}
