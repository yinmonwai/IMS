<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAmendAttachmentsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('amend_attachments', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('applicationHead_id');
            $table->unsignedBigInteger('status_id')->nullable(); 
            $table->text('path'); 
            $table->unsignedBigInteger('attach_description_id'); 
            $table->string('FileSize');             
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
        Schema::dropIfExists('amend_attachments');
    }
}
