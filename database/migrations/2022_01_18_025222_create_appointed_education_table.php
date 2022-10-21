<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAppointedEducationTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('appointed_education', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('labourOpening_id')->nullable();
            $table->string('EducationBackground')->nullable();
            $table->string('InstitutionName')->nullable();
            $table->string('StartDate')->nullable();
            $table->string('EndDate')->nullable();
            $table->foreign('labourOpening_id')->references('id')->on('appointed_labour_openings');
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
        Schema::dropIfExists('appointed_education');
    }
}
