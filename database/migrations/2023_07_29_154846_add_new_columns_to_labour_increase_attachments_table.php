<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddNewColumnsToLabourIncreaseAttachmentsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('labour_increase_attachments', function (Blueprint $table) {
            $table->text('IssuedCapitalPath')->nullable();
            $table->string('IssuedCapitalFileSize')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('labour_increase_attachments', function (Blueprint $table) {
            $table->dropColumn('IssuedCapitalPath');
            $table->dropColumn('IssuedCapitalFileSize');
        });
    }
}
