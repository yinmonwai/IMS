<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateEducationDraftsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('education_drafts', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('labourDetailDraft_id')->nullable();
            $table->string('EducationBackground')->nullable();
            $table->string('InstitutionName')->nullable();
            $table->string('StartDate')->nullable();
            $table->string('EndDate')->nullable();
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
        Schema::dropIfExists('education_drafts');
    }
}
