<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddNrcandpassportToDirectorProfilesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('director_profiles', function (Blueprint $table) {
            $table->text('nrcandpassport')->nullable()->after('nationality');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('director_profiles', function (Blueprint $table) {
            $table->dropColumn('nrcandpassport');
        });
    }
}
