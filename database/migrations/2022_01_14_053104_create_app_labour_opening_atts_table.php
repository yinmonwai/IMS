<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAppLabourOpeningAttsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('app_labour_opening_atts', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('appLabourOpening_id');
            $table->text('FilePath'); 
            $table->text('description'); 
            $table->string('FileSize'); 
            $table->foreign('appLabourOpening_id')->references('id')->on('appointed_labour_openings');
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
        Schema::dropIfExists('app_labour_opening_atts');
    }
}
