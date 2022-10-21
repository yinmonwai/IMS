<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateLandLeaseContractHistoriesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('land_lease_contract_histories', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('applicationHead_id');
            $table->unsignedBigInteger('user_id')->nullable();
            $table->date('leaseStartDate')->nullable();
            $table->date('leaseEndDate')->nullable();
            $table->text('leasePeriod')->nullable();
            $table->string('OwnerType')->nullable();
            $table->text('Name')->nullable();
            $table->text('CompanyName')->nullable();
            $table->text('CompanyRegistrationNo')->nullable();
            $table->text('GovernmentName')->nullable();
            $table->text('ContactName')->nullable();
            $table->text('ContactPosition')->nullable();
            $table->text('ContactPhone')->nullable();
            $table->text('ContactEmail')->nullable();
            $table->text('landAreaAcres')->nullable();
            $table->text('landType')->nullable();
            $table->text('leasePriceOneYear')->nullable();
            $table->text('leasePriceOneMonth')->nullable();
            $table->text('rentTypes')->nullable();
            $table->text('DetailAddress')->nullable();
            $table->integer('currency_id')->nullable();
            $table->text('otherRental')->nullable();
            
            $table->foreign('user_id')->references('id')->on('users');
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
        Schema::dropIfExists('land_lease_contract_histories');
    }
}
