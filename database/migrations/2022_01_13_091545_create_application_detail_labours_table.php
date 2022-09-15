<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateApplicationDetailLaboursTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('application_detail_labours', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('applicationHead_id'); 
            $table->string('status_id');           
            $table->text('LabourName');
            $table->text('PassportNo');
            $table->text('phone');
            $table->text('email');
            $table->string('nationality_id'); 
            $table->date('DateOfBirth');
            $table->string('gender');
            $table->string('MaritalStatus');
            $table->string('CurrentSalary');
            $table->string('currency_id'); 
            $table->string('country_id');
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
            $table->string('previous_position_id')->nullable();
            $table->string('PermitNo')->nullable();
            $table->date('PermitDate')->nullable();
            $table->string('salary')->nullable();
            $table->string('WorkDuration')->nullable();
            $table->string('Graduated')->nullable();
            $table->enum('ResignStatus', ['yes', 'no']);
            $table->date('CompanyResignDate')->nullable();
            $table->date('SystemResignDate')->nullable();
            
    
            $table->text('SystemResignAttach')->nullable();
            $table->string('SystemResignFileSize')->nullable();
            $table->text('MICPermitResign')->nullable();
            $table->string('MICResignFileSize')->nullable();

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
            $table->foreign('applicationHead_id')->references('id')->on('application_heads');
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
        Schema::dropIfExists('application_detail_labours');
    }
}
