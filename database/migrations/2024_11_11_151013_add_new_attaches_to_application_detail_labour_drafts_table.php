<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddNewAttachesToApplicationDetailLabourDraftsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('application_detail_labour_drafts', function (Blueprint $table) {
            $table->string('delegate_att')->nullable();
            $table->text('delegate_att_file_size')->nullable();
            $table->string('CurrentAppointedLabourLocal')->nullable();
            $table->text('CurrentAppointedLabourLocalFileSize')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('application_detail_labour_drafts', function (Blueprint $table) {
            $table->dropColumn('delegate_att');
            $table->dropColumn('delegate_att_file_size');
            $table->dropColumn('CurrentAppointedLabourLocal');
            $table->dropColumn('CurrentAppointedLabourLocalFileSize');
        });
    }
}
