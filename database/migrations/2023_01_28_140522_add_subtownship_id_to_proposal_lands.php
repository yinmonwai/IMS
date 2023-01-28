<?php

use App\Models\Subtownship;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddSubtownshipIdToProposalLands extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('proposal_lands', function (Blueprint $table) {
            $table->foreignIdFor(Subtownship::class)->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('proposal_lands', function (Blueprint $table) {
            $table->dropColumn('subtownship_id');
        });
    }
}
