<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddNewColumnsToApplicationHeadsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('application_heads', function (Blueprint $table) {
            $table->integer('inc_local_approved')->nullable();
            $table->integer('appointed_local_approved')->nullable();
            $table->integer('inc_foreign_approved')->nullable();
            $table->integer('appointed_foreign_approved')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('application_heads', function (Blueprint $table) {
            $table->dropColumn('inc_local_approved');
            $table->dropColumn('appointed_local_approved');
            $table->dropColumn('inc_foreign_approved');
            $table->dropColumn('appointed_foreign_approved');
        });
    }
}
