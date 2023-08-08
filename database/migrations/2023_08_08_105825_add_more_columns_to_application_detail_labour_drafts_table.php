<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddMoreColumnsToApplicationDetailLabourDraftsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('application_detail_labour_drafts', function (Blueprint $table) {
            $table->string('stay_duration')->nullable();
            $table->string('entry')->nullable();
            $table->text('receipt')->nullable();
            $table->string('receiptFileSize')->nullable();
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
            $table->dropColumn('stay_duration');
            $table->dropColumn('entry');
            $table->dropColumn('receipt');
            $table->dropColumn('receiptFileSize');
        });
    }
}
