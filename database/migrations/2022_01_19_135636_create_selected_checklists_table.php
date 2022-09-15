<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSelectedChecklistsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('selected_checklists', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('applicationHead_id'); 
            $table->unsignedBigInteger('app_type_checklist_id');
            $table->string('isChecked');   
            $table->foreign('applicationHead_id')->references('id')->on('application_heads');
            $table->foreign('app_type_checklist_id')->references('id')->on('app_type_checklists');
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
        Schema::dropIfExists('selected_checklists');
    }
}
