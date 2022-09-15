<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAppDetailStopEnterprisesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('app_detail_stop_enterprises', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('applicationHead_id')->nullable();
            $table->unsignedBigInteger('user_id')->nullable();
            $table->string('status_id')->nullable();
            $table->date('FromDate')->nullable();
            $table->date('ToDate')->nullable();
            $table->text('Peroid')->nullable();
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
        Schema::dropIfExists('app_detail_stop_enterprises');
    }
}
