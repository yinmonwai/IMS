<?php

use App\Models\Country;
use App\Models\CreditorRelation;
use App\Models\TermRange;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColumnsToLoanInformation extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('loan_information', function (Blueprint $table) {
            $table->foreignIdFor(Country::class)->nullable()->constrained();
            $table->foreignIdFor(CreditorRelation::class)->nullable();
            $table->foreignIdFor(TermRange::class)->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('loan_information', function (Blueprint $table) {
            $table->dropConstrainedForeignId('country_id');
            $table->dropColumn('creditor_relation_id');
            $table->dropColumn('term_range_id');
        });
    }
}
