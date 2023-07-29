<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateLabourOtherAttachmentDraftsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('labour_other_attachment_drafts', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('labourDraft_id')->nullable();
            $table->foreign('labourDraft_id')->references('id')->on('application_detail_labour_drafts');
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
        Schema::dropIfExists('labour_other_attachment_drafts');
    }
}
