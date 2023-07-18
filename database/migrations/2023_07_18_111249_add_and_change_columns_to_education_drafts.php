<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddAndChangeColumnsToEducationDrafts extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('education_drafts', function (Blueprint $table) {
            $table->dropColumn('EducationBackground');
            $table->unsignedBigInteger('education_background_id')->nullable();
            $table->foreign('education_background_id')->references('id')->on('education_backgrounds');
            $table->text('degreeName')->nullable();
            $table->text('major')->nullable();
            $table->text('certificateNo')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('education_drafts', function (Blueprint $table) {
            $table->string('EducationBackground')->nullable();
            $table->dropConstrainedForeignId('education_background_id');
            $table->dropColumn('degreeName');
            $table->dropColumn('major');
            $table->dropColumn('certificateNo');
        });
    }
}
