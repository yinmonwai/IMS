<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateApplicationLabourOtherAttachmentsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('application_labour_other_attachments', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('labour_id')->nullable();
            $table->foreign('labour_id')->references('id')->on('application_detail_labours');
            $table->text('title');
            $table->text('attachment');
            $table->string('attachmentSize');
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
        Schema::dropIfExists('application_labour_other_attachments');
    }
}
