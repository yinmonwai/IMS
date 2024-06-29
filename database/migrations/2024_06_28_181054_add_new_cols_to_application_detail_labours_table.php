<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddNewColsToApplicationDetailLaboursTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('application_detail_labours', function (Blueprint $table) {
            $table->string('delegate_att')->nullable();
            $table->text('delegate_att_file_size')->nullable();
            $table->string('form_12a')->nullable();
            $table->text('form12aFileSize')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('application_detail_labours', function (Blueprint $table) {
            $table->dropColumn('delegate_att');
            $table->dropColumn('delegate_att_file_size');
            $table->dropColumn('form_12a');
            $table->dropColumn('form12aFileSize');
        });
    }
}
