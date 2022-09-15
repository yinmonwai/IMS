<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateProfileRemarkHistoriesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('profile_remark_histories', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('profile_id');
            $table->string('status');
            $table->text('remark');
            $table->unsignedBigInteger('submitted_by');
            $table->unsignedBigInteger('submitted_section_id');
            $table->foreign('submitted_section_id')->references('id')->on('sections');
            $table->foreign('submitted_by')->references('id')->on('admins');
            $table->foreign('profile_id')->references('id')->on('profiles');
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
        Schema::dropIfExists('profile_remark_histories');
    }
}
