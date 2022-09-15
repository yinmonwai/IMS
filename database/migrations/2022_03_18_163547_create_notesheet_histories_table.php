<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateNotesheetHistoriesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('notesheet_histories', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('applicationHead_id');
            $table->date('ChecklistDate')->nullable();
            $table->text('ChecklistComment')->nullable();
            $table->unsignedBigInteger('writtenBy_id')->nullable(); 
            $table->unsignedBigInteger('writtenBy_rank_id')->nullable(); 
            $table->unsignedBigInteger('checkBy_id')->nullable(); 
            $table->unsignedBigInteger('checkBy_rank_id')->nullable(); 
            $table->unsignedBigInteger('manageBy_id')->nullable();
            $table->unsignedBigInteger('manageBy_rank_id')->nullable();

            $table->foreign('writtenBy_id')->references('id')->on('admins');
            $table->foreign('checkBy_id')->references('id')->on('admins');
            $table->foreign('manageBy_id')->references('id')->on('admins');

            $table->foreign('writtenBy_rank_id')->references('id')->on('ranks');
            $table->foreign('checkBy_rank_id')->references('id')->on('ranks');
            $table->foreign('manageBy_rank_id')->references('id')->on('ranks');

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
        Schema::dropIfExists('notesheet_histories');
    }
}
