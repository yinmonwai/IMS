<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSubLeaseLandReportsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('sub_lease_land_reports', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->string('name');
            $table->string('fatherName');
            $table->string('nrc')->nullable();
            $table->string('passport')->nullable();
            $table->text('address');
            $table->string('citizenship');
            $table->string('phone');
            $table->string('email');
            $table->string('parentCompany');
            $table->string('invType');
            $table->text('parentCompanyAddress');
            $table->string('landOwner');
            $table->string('landType');
            $table->string('rentPeriod');
            $table->string('renterName');
            $table->string('renterNrc');
            $table->text('localAddress');
            $table->integer('landAcre');
            $table->text('noOfBuilding');
            $table->double('buildingAmount');
            $table->string('landPeriod');
            $table->text('landAddress');
            $table->double('landPrice');
            $table->double('premiumPrice');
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
        Schema::dropIfExists('sub_lease_land_reports');
    }
}
