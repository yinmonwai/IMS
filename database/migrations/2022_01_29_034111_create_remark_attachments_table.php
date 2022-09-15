<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateRemarkAttachmentsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('remark_attachments', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('remark_id');
            $table->text('path'); 
            $table->text('description'); 
            $table->string('FileSize'); 
            $table->foreign('remark_id')->references('id')->on('remarks');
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
        Schema::dropIfExists('remark_attachments');
    }
}
