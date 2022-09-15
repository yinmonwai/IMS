<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAppDetailTypeofBusinessAmendsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('app_detail_typeof_business_amends', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('applicationHead_id')->nullable();
            $table->unsignedBigInteger('user_id');
            $table->integer('status_id')->nullable();
            $table->unsignedBigInteger('businessActivity_id')->nullable();
            $table->text('BusinessTypeDes')->nullable();
            $table->string('ChangeType')->nullable();
            $table->string('IsChangeInv')->nullable();
            $table->string('IsChangeEmployee')->nullable();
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
        Schema::dropIfExists('app_detail_typeof_business_amends');
    }
}
