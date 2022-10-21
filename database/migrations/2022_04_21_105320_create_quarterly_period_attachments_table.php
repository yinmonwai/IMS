<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateQuarterlyPeriodAttachmentsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('quarterly_period_attachments', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('quarterly_report_id');
            $table->unsignedBigInteger('attach_description_id');
            $table->text('path');
            $table->string('FileSize');
            $table->foreign('attach_description_id')->references('id')->on('attach_descriptions');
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
        Schema::dropIfExists('quarterly_period_attachments');
    }
}
