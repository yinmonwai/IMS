<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateConstructionPeriodExtendHistoriesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('construction_period_extend_histories', function (Blueprint $table) {
            $table->id();
            $table->integer('ApplyTimes')->nullable();
            $table->date('construction_date_from')->nullable();
            $table->date('construction_date_to')->nullable();
            $table->integer('ConstructionYear')->nullable();
            $table->integer('ConstructionMonth')->nullable();
            $table->integer('ConstructionDay')->nullable();
            $table->unsignedBigInteger('applicationHead_id')->nullable();
            $table->unsignedBigInteger('profile_id')->nullable();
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
        Schema::dropIfExists('construction_period_extend_histories');
    }
}
