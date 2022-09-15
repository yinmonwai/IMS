<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateHotelTourismReceiptsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('hotel_tourism_receipts', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id')->nullable();
            $table->unsignedBigInteger('profile_id')->nullable();
            $table->unsignedBigInteger('report_id')->nullable();
            $table->date('LastYearStart')->nullable();
            $table->date('LastYearEnd')->nullable();
            $table->date('CurrentYearStart')->nullable();
            $table->date('CurrentYearEnd')->nullable();
            $table->date('EstimatedYearStart')->nullable();
            $table->date('EstimatedYearEnd')->nullable();
            $table->double('LastYearRoomRentFee')->nullable();
            $table->double('CurrentRoomRentFee')->nullable();
            $table->double('EstimatedRoomRentFee')->nullable();
            $table->double('LastYearFoodIncome')->nullable();
            $table->double('CurrentFoodIncome')->nullable();
            $table->double('EstimatedFoodIncome')->nullable();
            $table->double('LastYearCarRentFee')->nullable();
            $table->double('CurrentCarRentFee')->nullable();
            $table->double('EstimatedCarRentFee')->nullable();
            $table->double('LastYearOperationFee')->nullable();
            $table->double('CurrentOperationFee')->nullable();
            $table->double('EstimatedOperationFee')->nullable();
            $table->double('LastYearOthers')->nullable();
            $table->double('CurrentOthers')->nullable();
            $table->double('EstimatedOthers')->nullable();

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
        Schema::dropIfExists('hotel_tourism_receipts');
    }
}
