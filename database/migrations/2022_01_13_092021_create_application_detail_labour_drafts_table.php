<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateApplicationDetailLabourDraftsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('application_detail_labour_drafts', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id'); 
            $table->text('LabourName');
            $table->text('PassportNo');
            $table->text('phone');
            $table->text('email');
            $table->unsignedBigInteger('nationality_id'); 
            $table->date('DateOfBirth');
            $table->string('gender');
            $table->string('MaritalStatus');
            $table->string('CurrentSalary');
            $table->unsignedBigInteger('currency_id'); 
            $table->unsignedBigInteger('country_id');
            $table->date('PassportIssueDate');
            $table->date('PassportExpireDate');
            $table->date('ArrivalDate');
            $table->date('StayExpireDate');
            $table->string('StayExtensionTime');
            $table->text('LocalAddress');
            $table->text('ForeignAddress');
            $table->date('StartWorkingDate');
            $table->date('EndWorkingDate');
            $table->unsignedBigInteger('position_id')->nullable();

            $table->string('workInMyanmar')->nullable();
            $table->text('PreviousCompanyName')->nullable();
            $table->unsignedBigInteger('previous_position_id')->nullable();
            $table->string('PermitNo')->nullable();
            $table->date('PermitDate')->nullable();
            $table->double('salary')->nullable();
            $table->string('WorkDuration')->nullable();
            $table->string('Graduated')->nullable();
            
            $table->text('MICPermitAttach')->nullable();
            $table->string('MICPermitFileSize')->nullable();
            $table->text('CompanyResignAttach')->nullable();
            $table->string('CompanyResignFileSize')->nullable();

            $table->text('PassportCopyAttach');
            $table->string('PassportCopyFileSize');
            $table->text('CertificateAttach');
            $table->string('CertificateFileSize');
            $table->text('NotryAttach');
            $table->string('NotryFileSize');
            $table->text('LabourPhotoAttach');
            $table->string('LabourPhotoFileSize');
            $table->text('CompanyAgreementAttach')->nullable();
            $table->string('CompanyAgreementFileSize')->nullable();
            
            $table->foreign('position_id')->references('id')->on('positions');
            $table->foreign('nationality_id')->references('id')->on('nationalities');
            $table->foreign('user_id')->references('id')->on('users');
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
        Schema::dropIfExists('application_detail_labour_drafts');
    }
}
