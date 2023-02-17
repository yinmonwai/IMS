<?php

use App\Models\BusinessSystem;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class BusinessSystemForeignKeyToProfiles extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('profiles', function (Blueprint $table) {
            $table->dropColumn('BusinessSystem');
            $table->foreignIdFor(BusinessSystem::class)->nullable()->constrained()->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('profiles', function (Blueprint $table) {
            $table->string('BusinessSystem');
            $table->dropForeign(['business_system_id']);
            $table->dropColumn(['business_system_id']);
        });
    }
}
