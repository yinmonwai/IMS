<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateFiscalYearAnnualEquitiesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('fiscal_year_annual_equities', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id')->nullable();
            $table->unsignedBigInteger('profile_id')->nullable();
            $table->unsignedBigInteger('report_id')->nullable();
            $table->double('PaidUpLocal')->nullable();
            $table->double('PaidUpForeignKyat')->nullable();
            $table->double('PaidUpForeignUS')->nullable();
            $table->double('MachineLocal')->nullable();
            $table->double('MachineForeignKyat')->nullable();
            $table->double('MachineForeignUS')->nullable();
            $table->double('MaterialLocal')->nullable();
            $table->double('MaterialForeignKyat')->nullable();
            $table->double('MaterialForeignUS')->nullable();
            $table->double('VehicleLocal')->nullable();
            $table->double('VehicleForeignKyat')->nullable();
            $table->double('VehicleForeignUS')->nullable();
            $table->double('LandLocal')->nullable();
            $table->double('LandForeignKyat')->nullable();
            $table->double('LandForeignUS')->nullable();
            $table->double('BuildingLocal')->nullable();
            $table->double('BuildingForeignKyat')->nullable();
            $table->double('BuildingForeignUS')->nullable();
            $table->double('FurnitureLocal')->nullable();
            $table->double('FurnitureForeignKyat')->nullable();
            $table->double('FurnitureForeignUS')->nullable();
            $table->double('ShareLocal')->nullable();
            $table->double('ShareForeignKyat')->nullable();
            $table->double('ShareForeignUS')->nullable();
            $table->double('TechnologyLocal')->nullable();
            $table->double('TechnologyForeignKyat')->nullable();
            $table->double('TechnologyForeignUS')->nullable();
            $table->double('OthersLocal')->nullable();
            $table->double('OthersForeignKyat')->nullable();
            $table->double('OthersForeignUS')->nullable();
            $table->double('TotalLocal')->nullable();
            $table->double('TotalForeignKyat')->nullable();
            $table->double('TotalForeignUS')->nullable();
            $table->double('TotalAmount')->nullable();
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
        Schema::dropIfExists('fiscal_year_annual_equities');
    }
}
