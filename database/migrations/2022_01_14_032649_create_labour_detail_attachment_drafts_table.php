<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateLabourDetailAttachmentDraftsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('labour_detail_attachment_drafts', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('labourDetailDraft_id');
            $table->text('PassportCopyAttach'); 
            $table->text('CertificateAttach');
            $table->text('PermitAttach');
            $table->text('AirTicketAttach');
            $table->text('LabourPhotoAttach');
            $table->text('LabourSignAttach'); 
            $table->string('FileSize'); 
            $table->foreign('labourDetailDraft_id')->references('id')->on('application_detail_labour_drafts');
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
        Schema::dropIfExists('labour_detail_attachment_drafts');
    }
}
