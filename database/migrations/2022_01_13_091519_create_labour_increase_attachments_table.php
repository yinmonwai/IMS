<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateLabourIncreaseAttachmentsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('labour_increase_attachments', function (Blueprint $table) {
            $table->id();
            $table->text('reason');
            $table->text('companyLetterPath');
            $table->string('companyLetterFileSize');
            $table->text('BODPermitPath');
            $table->string('BODPermitFileSize');
            $table->text('IncreasePermitPath')->nullable();
            $table->string('IncreasePermitFileSize')->nullable();
            $table->unsignedBigInteger('applicationHead_id'); 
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
        Schema::dropIfExists('labour_increase_attachments');
    }
}
