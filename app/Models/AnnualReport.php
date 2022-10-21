<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AnnualReport extends Model
{
    use HasFactory;

    protected $fillable = ['user_id',
                        'profile_id',
                        'InvestorName',
                        'businessType_id',
                        'FromDate',
                        'ToDate',
                        'P_NameofEnterprise',
                        'NameofEnterprise',
                        'P_PermitNo',
                        'PermitNo',
                        'P_PermitDate',
                        'PermitDate',
                        'P_BusinessType',
                        'BusinessType',
                        'P_JVAgreeDate',
                        'JVAgreeDate',
                        'P_LeaseAgreeDate',
                        'LeaseAgreeDate',
                        'P_BOTAgreeDate',
                        'BOTAgreeDate',
                        'P_NoofIncorporation',
                        'NoofIncorporation',
                        'P_DateofIncorporation',
                        'DateofIncorporation',
                        'P_CompanyAddress',
                        'CompanyAddress',
                        'P_BusinessLocation',
                        'BusinessLocation',
                        'P_GovApprovalDate',
                        'GovApprovalDate',
                        'P_LandLeasePayment',
                        'LandLeasePayment',
                        'P_LandLeaseDate',
                        'LandLeaseDate',
                        'P_BankGruranteeAmt',
                        'BankGruranteeAmt',
                        'P_BankGruranteeDate',
                        'BankGruranteeDate',
                        'P_BankInsuranceAmt',
                        'BankInsuranceAmt',
                        'P_BankInsuranceDate',
                        'BankInsuranceDate',
                        'P_NoofBuilding',
                        'NoofBuilding',
                        'P_ConstructionDate',
                        'ConstructionDate',
                        'P_ConstructionProgress',
                        'ConstructionProgress',
                        'P_PeriodInitialDate',
                        'PeriodInitialDate',
                        'P_PeriodOfficialDate',
                        'PeriodOfficialDate',
                        'P_CommencementDate',
                        'CommencementDate',
                        'P_Others',
                        'Others'];
}
