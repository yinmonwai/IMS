<?php

use App\Models\ApplicationType;
use App\Models\PermitEndorsementType;
use App\Models\Rank;
use App\Models\Section;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateFormRankManagementTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('form_rank_management', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(Rank::class)->nullable()->constrained()->nullOnDelete();
            $table->foreignIdFor(ApplicationType::class)->nullable()->constrained()->nullOnDelete();
            $table->foreignIdFor(Section::class)->nullable()->constrained()->nullOnDelete();
            $table->foreignIdFor(PermitEndorsementType::class)->nullable()->constrained()->nullOnDelete();
            $table->boolean('is_assign')->default(false);
            $table->boolean('is_approve')->default(false);
            $table->boolean('is_reject')->default(false);
            $table->boolean('is_sendback')->default(false);
            $table->boolean('is_turndown')->default(false);
            $table->boolean('is_submit')->default(false);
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
        Schema::dropIfExists('form_rank_management');
    }
}
