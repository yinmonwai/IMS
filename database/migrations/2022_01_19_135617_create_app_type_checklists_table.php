<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAppTypeChecklistsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('app_type_checklists', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('applicationType_id'); 
            $table->text('checklist');       
            $table->foreign('applicationType_id')->references('id')->on('application_types'); 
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
        Schema::dropIfExists('app_type_checklists');
    }
}
