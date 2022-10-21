<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateQuarterlyPeriodReportsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('quarterly_period_reports', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('profile_id')->nullable();
            $table->text('quarterlyPeriod');
            $table->date('quarterly_period_from_date');
            $table->date('quarterly_period_to_date');
            $table->date('quarterly_period_due_date');
            $table->text('CompanyName');
            $table->text('PermitNo');
            $table->date('PermitDate');
            $table->text('CompanyRegistrationNo');
            $table->unsignedBigInteger('office_region_id')->nullable();
            $table->unsignedBigInteger('office_district_id')->nullable();
            $table->unsignedBigInteger('office_township_id')->nullable();
            $table->text('OfficeAddress')->nullable();
            $table->text('formOfInvestment')->nullable();
            $table->unsignedBigInteger('businessActivity_id')->nullable();
            $table->date('CommencementDate')->nullable();
            $table->date('expected_commence_date')->nullable();
            $table->string('landProgress')->nullable();
            $table->string('buildingProgress')->nullable();
            $table->date('building_progress_date')->nullable();
            $table->string('machineProgress')->nullable();
            $table->date('machine_progress_date')->nullable();

            $table->integer('mic_approve_local_emp')->nullable();
            $table->integer('mic_approve_foreign_emp')->nullable();
            $table->integer('appointed_emp')->nullable();

            $table->text('total_revenue_quarter')->nullable();;
            $table->text('total_value_export_quarter')->nullable();;
            $table->text('total_value_import_quarter')->nullable();;
            $table->text('value_raw_import_quarter')->nullable();;

            $table->foreign('profile_id')->references('id')->on('profiles');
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
        Schema::dropIfExists('quarterly_period_reports');
    }
}
