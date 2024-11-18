<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AmendmentController;
use App\Http\Controllers\ApplicationDetailLabourIncreaseController;
use App\Http\Controllers\AppointedLabourOpeningController;
use App\Http\Controllers\ExportDbController;
use App\Http\Controllers\FinanceController;
use App\Http\Controllers\FormController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\InspectionController;
use App\Http\Controllers\LabourIncreaseOpeningController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Proposal;
use App\Http\Controllers\Proposal\CapitalController;
use App\Http\Controllers\ProposalController;
use App\Http\Controllers\RawController;
use App\Http\Controllers\ReportingController;
use App\Http\Controllers\SuperAdminController;
use App\Http\Controllers\UserInfoController;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

// Route::get('/', function () {
//     return view('auth.login');
// });

Route::get('/tt', function () {
    $phpUnitVersion = \PHPUnit\Runner\Version::id();
    dd($phpUnitVersion);
});

Route::get('/clear-route', function () {
    Artisan::call('route:clear');

    return 'cleared';
});

Route::get('/clear-cache', function () {
    Artisan::call('cache:clear');

    return 'success clear';
});

// Route::view('/applyForms', 'applyForms')->name('applyForms');
Route::resource('user', UserInfoController::class)->only('store', 'index');

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
Route::get('/applyForms', [HomeController::class, 'applyForms'])->name('applyForms');

Route::view('/', 'main');

//Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home')->middleware('2fa');

// backend
Route::post('/imsPaymentRequest', [App\Http\Controllers\PaymentController::class, 'imsPaymentRequest'])->name('imsPaymentRequest');

// frontend
Route::post('/imsPaymentResponse', [App\Http\Controllers\PaymentController::class, 'imsPaymentResponse'])->name('imsPaymentResponse');

Route::get('/applyMachineTaxException', [App\Http\Controllers\MachineController::class, 'applyMachineTaxException'])->name('applyMachineTaxException');
Route::get('/applyLabour', [App\Http\Controllers\LabourApplicationController::class, 'applyLabour'])->name('applyLabour');
Route::post('/form_emp_create', [App\Http\Controllers\LabourApplicationController::class, 'form_emp_create'])->name('form_emp_create');
Route::delete('/form_emp_del/{id}', [App\Http\Controllers\LabourApplicationController::class, 'form_emp_del'])->name('form_emp_del');
Route::patch('/form_emp_edit/{id}', [App\Http\Controllers\LabourApplicationController::class, 'form_emp_edit'])->name('form_emp_edit');

Route::post('/getKeyGenerate', [App\Http\Controllers\PaymentController::class, 'getKeyGenerate'])->name('getKeyGenerate');
Route::post('/apiFormShow', [App\Http\Controllers\PaymentController::class, 'apiFormShow'])->name('apiFormShow');

Route::middleware(['auth', 'approve'])->prefix('profile')->name('proposal.')->group(function () {
    Route::resource('/', Proposal\ProfileController::class)->only(['index', 'store']);
    Route::resource('investor', Proposal\InvestorController::class)->only(['index', 'store']);
    Route::delete('investor_passport_copy_del', [Proposal\InvestorController::class, 'delete_attach'])->name('investor_passport_copy_del');
    Route::resource('business', Proposal\BusinessController::class)->only(['index', 'store']);
    Route::resource('location', Proposal\LocationController::class)->only(['index', 'store']);
    Route::delete('land_attach_del', [Proposal\LocationController::class, 'delete_attach'])->name('land_attach_del');
    Route::resource('capital', Proposal\CapitalController::class)->only(['index', 'store']);
    Route::delete('capital_attach_del/', [Proposal\CapitalController::class, 'delete_attaches'])->name('capital_attach_del');
    Route::resource('labour', Proposal\LabourController::class)->only(['index', 'store']);
    Route::delete('labour_attach_del/', [Proposal\LabourController::class, 'delete_attaches'])->name('labour_attach_del');
    Route::resource('machine', Proposal\MachineController::class)->only(['index', 'store']);
    Route::delete('machine_attach_del', [Proposal\MachineController::class, 'delete_attach'])->name('machine_attach_del');
    Route::resource('raw', Proposal\RawController::class)->only(['index', 'store']);
    Route::delete('raw_attach_del', [Proposal\RawController::class, 'delete_attach'])->name('raw_attach_del');
    Route::resource('production', Proposal\ProductionController::class)->only(['index', 'store']);
    Route::resource('attachment', Proposal\AttachmentController::class)->only(['index', 'store']);
    Route::delete('group_attach_del', [Proposal\AttachmentController::class, 'delete_attach'])->name('group_attach_del');
    Route::delete('invest_plan_del/{id}', [Proposal\CapitalController::class, 'delete_attach'])->name('invest_plan_del');
    Route::delete('production_attach_del', [Proposal\ProductionController::class, 'delete_attach'])->name('production_attach_del');
});

Route::controller(ProfileController::class)->group(function () {
    // ajax start

    //director
    Route::post('director', 'addDirector')->name('addDirector');
    Route::get('/get-director', 'fetchDirector')->name('getDirector');
    Route::get('/get-getindidirector/{director}', 'getindidirector')->name('getindidirector');
    Route::delete('/delete-director', 'deleteDirector')->name('deleteDirector');

    //land rent
    Route::post('landRent', 'addLandRent')->name('addLandRent');
    Route::get('/get-landRent/{id}', 'fetchLandRent')->name('getLandRent');
    Route::delete('/delete-landRent', 'deleteLandRent')->name('deleteLandRent');

    //land rent
    Route::post('landArea', 'addLandArea')->name('addLandArea');
    Route::get('/get-landArea', 'fetchLandArea')->name('getLandArea');
    Route::delete('/delete-landArea', 'deleteLandArea')->name('deleteLandArea');

    //shareholder
    Route::post('shareholder', 'addShareholder')->name('addShareholder');
    Route::get('/get-getindishareholder/{shareholder}', 'getindishareholder')->name('getindishareholder');
    Route::get('/get-shareholder', 'fetchShareholder')->name('getShareholder');
    Route::get('/show-shareholder', 'showShareholder')->name('showShareholder');
    Route::delete('/delete-shareholder', 'deleteShareholder')->name('deleteShareholder');
    Route::get('/detail-shareholder', 'detailShareholder')->name('detailShareholder');

    Route::get('/detail-investCom', 'detailInvestCom')->name('detailInvestCom');
    Route::delete('/otherCapitalDelete/{capitalId}', 'otherCapitalDelete')->name('otherCapitalDelete');
    Route::get('/get-othercapital', 'fetchothercapital')->name('fetchothercapital');

    //export country
    Route::post('exportCountry', 'addExportCountry')->name('addExportCountry');
    Route::get('/get-exportCountry', 'fetchExportCountry')->name('getExportCountry');
    Route::delete('/delete-exportCountry', 'deleteExportCountry')->name('deleteExportCountry');

    //building info
    Route::post('buildingInfo', 'addBuildingInfo')->name('addBuildingInfo');
    Route::get('/get-buildingInfo', 'fetchBuildingInfo')->name('getBuildingInfo');
    Route::delete('/delete-buildingInfo', 'deleteBuildingInfo')->name('deleteBuildingInfo');

    // land info
    Route::get('initialLandInfo', 'initialLandInfo')->name('initialLandInfo');
    Route::post('cancleLandInfo', 'cancleLandInfo')->name('cancleLandInfo');
    Route::post('addLandInfo', 'addLandInfo')->name('addLandInfo');
    Route::get('fetchLandInfo', 'fetchLandInfo')->name('fetchLandInfo');
    Route::get('viewLandInfo', 'viewLandInfo')->name('viewLandInfo');
    Route::delete('/deleteLandInfo', 'deleteLandInfo')->name('deleteLandInfo');

    //landRentInfo for edit
    Route::get('initialLandRendModal', 'initialLandRendModal')->name('initialLandRendModal');
    Route::get('viewLandRentInfo', 'viewLandRentInfo')->name('viewLandRentInfo');

    //buildingInfo for edit
    Route::get('viewBuildingInfo', 'viewBuildingInfo')->name('viewBuildingInfo');

    //land area info for edit
    Route::get('viewLandAreaInfo', 'viewLandAreaInfo')->name('viewLandAreaInfo');

    //loan info for edit
    Route::get('viewLoanInfo', 'viewLoanInfo')->name('viewLoanInfo');

    //foreign capital brought info for edit
    Route::get('viewForeignCapitalInfo', 'viewForeignCapitalInfo')->name('viewForeignCapitalInfo');

    //re_investment info for edit
    Route::get('viewReInvestInfo', 'viewReInvestInfo')->name('viewReInvestInfo');

    //transfer info for edit
    Route::get('viewTransferInfo', 'viewTransferInfo')->name('viewTransferInfo');

    //jointcompany
    Route::post('jointCompany', 'addjointComapany')->name('addJointCompany');
    Route::get('/get-jointCompany', 'fetchJointCompany')->name('getJointCompany');
    Route::delete('/delete-jointCom', 'deleteJointCom')->name('deleteJointCompany');

    //affiliateCompany
    Route::post('/affiliate', 'addAffiliateCompany')->name('addAffiliateCompany');
    Route::get('/get-affiliateCompany', 'fetchAffiliateCompany')->name('getAffiliateCompany');
    Route::get('/get-getindividualAffiliateCompany/{company}', 'getindividualAffiliateCompany')->name('getindividualAffiliateCompany');
    Route::delete('/delete-affiliateCom', 'deleteAffiliateCom')->name('deleteAffiliateCom');

    //appointed employee
    Route::post('/addAppointedEmployee', 'addAppointedEmployee')->name('addAppointedEmployee');
    Route::get('/getAppointedEmployee', 'getAppointedEmployee')->name('getAppointedEmployee');
    Route::delete('/deleteAppointedEmployee', 'deleteAppointedEmployee')->name('deleteAppointedEmployee');
    Route::get('/getIndividualEmployee', 'getIndividualEmployee')->name('getIndividualEmployee');
    Route::delete('/delete_labourcard_attach', 'delete_labourcard_attach')->name('delete_labourcard_attach');

    //loan info
    Route::post('loanInfo', 'addLoanInfo')->name('addLoanInfo');
    Route::get('/get-loanInfo', 'fetchLoanInfo')->name('getLoanInfo');
    Route::delete('/delete-loanInfo', 'deleteLoanInfo')->name('deleteLoanInfo');

    //foreign capital brought info
    Route::post('addForeignCapitalBrought', 'addForeignCapitalBrought')->name('addForeignCapitalBrought');
    Route::get('/getForeignCapitalBrought', 'getForeignCapitalBrought')->name('getForeignCapitalBrought');
    Route::delete('/delForeignCapitalBrought', 'delForeignCapitalBrought')->name('delForeignCapitalBrought');

    //constuction period info
    Route::post('constructionInfo', 'addConstructionInfo')->name('addConstructionInfo');
    Route::get('/get-getindiconstruction/{construction}', 'getindiconstruction')->name('getindiconstruction');
    Route::get('/get-constructionInfo', 'fetchConstructionInfo')->name('fetchConstructionInfo');
    Route::delete('/delete-constructionInfo', 'deleteConstructionInfo')->name('deleteConstructionInfo');

    //form of investment company info
    Route::post('investCompany', 'addInvestCompany')->name('addInvestCompany');
    Route::get('/get-InvestCompany', 'fetchInvestCompany')->name('getInvestCompany');
    Route::delete('/delete-InvestCompany', 'deleteInvestCompany')->name('deleteInvestCompany');

    //amend form of investment company info
    Route::post('amendInvestCompany', 'addAmendInvestCompany')->name('addAmendInvestCompany');
    Route::get('/get-InvestCompanyAmend', 'fetchInvestCompanyAmend')->name('getInvestCompanyAmend');
    Route::delete('/delete-InvestCompanyAmend', 'deleteInvestCompanyAmend')->name('deleteInvestCompanyAmend');

    //capital transfer info
    Route::post('capitalInfo', 'addCapitalInfo')->name('addCapitalInfo');
    Route::get('/get-capitalInfo', 'fetchCapitalInfo')->name('getCapitalInfo');
    Route::delete('/delete-capitalInfo', 'deleteCapital')->name('deleteCapitalInfo');

    //profile
    Route::get('InvestmentDivision', 'investmentDivision')->name('investmentDivision');

    //business zone with region select
    Route::get('BusinessZone', 'fetchBusinessZone')->name('fetchBusinessZone');

    //ISIC business type by sector with business sectors
    Route::get('BusinessSector', 'fetchBusinessSector')->name('fetchbusinessSector');
    //ajax end
});

Route::controller(ProposalController::class)->group(function () {
    //employee
    Route::post('employee', 'addEmployee')->name('employee.add');
    Route::get('get-employee/{position}', 'getEmployee')->name('employee.get');
    Route::get('/index-employee', 'fetchEmployee')->name('employee.index');
    Route::delete('/delete-employee', 'deleteEmployee')->name('employee.delete');

    // maybe extract this into a resource controller
    Route::post('/actual_products', 'createActualProduct')->name('actual_products.create');
    Route::get('/actual_products', 'getActualProducts')->name('actual_products.all');
    Route::get('/actual_products/{id}', 'getActualProduct')->name('actual_products.get');
    Route::put('/actual_products/{id}', 'updateActualProduct')->name('actual_products.update');
    Route::delete('/actual_products/{id}', 'deleteActualProduct')->name('actual_products.delete');

    // maybe extract this into a resource controller
    Route::post('/actual_services', 'createActualService')->name('actual_services.create');
    Route::get('/actual_services', 'getActualServices')->name('actual_services.all');
    Route::get('/actual_services/{id}', 'getActualService')->name('actual_services.get');
    Route::put('/actual_services/{id}', 'updateActualService')->name('actual_services.update');
    Route::delete('/actual_services/{id}', 'deleteActualService')->name('actual_services.delete');
});

Auth::routes();

Route::get('2fa', [App\Http\Controllers\TwoFAController::class, 'index'])->name('2fa.index');
Route::post('2fa', [App\Http\Controllers\TwoFAController::class, 'store'])->name('2fa.post');
Route::get('2fa/reset', [App\Http\Controllers\TwoFAController::class, 'resend'])->name('2fa.resend');

// captcha
// Route::get('/reload-captcha', [App\Http\Controllers\Auth\RegisterController::class, 'reloadCaptcha'])->name('reload-captcha');

// New labour apply Routes
// Route::get('/applyLabour', [App\Http\Controllers\LabourApplicationController::class, 'applyLabour'])->name('applyLabour');
Route::get('/applyNewLabours', [App\Http\Controllers\LabourApplicationController::class, 'applyNewLabours'])->name('applyNewLabours');
Route::post('/applyNewLabours/draft', [App\Http\Controllers\LabourApplicationController::class, 'storeDraft'])->name('applyNewLabours.storeDraft');
Route::get('/applyLabour/edit/{id}', [App\Http\Controllers\LabourApplicationController::class, 'edit'])->name('applyLabour.edit');
Route::post('/applyLabour/update/{id}', [App\Http\Controllers\LabourApplicationController::class, 'update'])->name('applyLabour.update');
Route::delete('/delete-other-attachment', [App\Http\Controllers\LabourApplicationController::class, 'other_attach_delete'])->name('applyLabour.otherattachdelete');
Route::delete('/applyLabour/delete/{id}', [App\Http\Controllers\LabourApplicationController::class, 'delete'])->name('applyLabour.delete');
Route::post('/applyLabour/storeAllForm/{id}', [App\Http\Controllers\LabourApplicationController::class, 'storeAllForm'])->name('applyLabour.storeAllForm');
Route::post('/applyLabour/draftFiles', [App\Http\Controllers\LabourApplicationController::class, 'draftFiles'])->name('applyLabour.draftFiles');
Route::post('/reapplyLabour/draftFiles', [App\Http\Controllers\LabourApplicationController::class, 'reapplyDraftFiles'])->name('reapplyLabour.draftFiles');
Route::delete('applyLabour/education/{id}', [App\Http\Controllers\LabourApplicationController::class, 'educationDelete'])->name('education.delete');

Route::get('/applyOpeningLabour', [App\Http\Controllers\LabourApplicationController::class, 'applyOpeningLabour'])->name('applyOpeningLabour');

Route::get('/applyNewOpeningLabours', [App\Http\Controllers\LabourApplicationController::class, 'applyNewOpeningLabours'])->name('applyNewOpeningLabours');
Route::post('/applyOpeningLabours/store', [App\Http\Controllers\LabourApplicationController::class, 'openingStore'])->name('applyNewOpeningLabours.store');
Route::get('/applyOpeningLabour/edit/{id}', [App\Http\Controllers\LabourApplicationController::class, 'editOpeningLabour'])->name('applyOpeningLabour.edit');
Route::delete('/applyOpeningLabours/delete/{id}', [App\Http\Controllers\LabourApplicationController::class, 'deleteOpeningLabour'])->name('applyOpeningLabour.delete');
Route::get('/applyOpeningLabours/storeAllForm/', [App\Http\Controllers\LabourApplicationController::class, 'storeAllOpeningForm'])->name('applyOpeningLabour.storeAllOpeningForm');
Route::post('/applyOpeningLabour/update/{id}', [App\Http\Controllers\LabourApplicationController::class, 'updateOpeningLabour'])->name('applyOpeningLabour.update');

//labour increase opening
Route::resource('increaseOpeningEmployee', LabourIncreaseOpeningController::class);
Route::get('/edit-openingEmployee', [App\Http\Controllers\LabourIncreaseOpeningController::class, 'editOpeningLabour'])->name('openingEmployee.edit');
Route::post('/update-openingEmployee', [App\Http\Controllers\LabourIncreaseOpeningController::class, 'updateOpeningLabour'])->name('openingEmployee.update');
Route::get('/increaseOpenEmp/storeAllForm/', [App\Http\Controllers\LabourIncreaseOpeningController::class, 'storeAll'])->name('applyIncreaseLabour.storeAll');

//labour increase
Route::resource('increaseLabour', ApplicationDetailLabourIncreaseController::class);
Route::get('/edit-increaseEmployee', [App\Http\Controllers\ApplicationDetailLabourIncreaseController::class, 'editIncreaseLabour'])->name('increaseLabour.edit');
Route::post('/update-increaseEmployee', [App\Http\Controllers\ApplicationDetailLabourIncreaseController::class, 'updateIncreaseLabour'])->name('increaseLabour.update');
Route::post('/increaseEmp/storeAllForm/{id}', [App\Http\Controllers\ApplicationDetailLabourIncreaseController::class, 'storeAll'])->name('increaseLabour.storeAll');

//appointed employee list
Route::resource('appointedLabour', AppointedLabourOpeningController::class);
Route::get('/approveLabour/{id}', [App\Http\Controllers\AppointedLabourOpeningController::class, 'editApproveLabour'])->name('approveLabour.edit');
Route::get('/resignAppointedLabour/{id}', [App\Http\Controllers\AppointedLabourOpeningController::class, 'resignAppointedLabour'])->name('appointedLabour.resign');
Route::get('/resignApproveLabour/{id}', [App\Http\Controllers\AppointedLabourOpeningController::class, 'resignApproveLabour'])->name('approveLabour.resign');
Route::post('/updateApproveLabour/{id}', [App\Http\Controllers\AppointedLabourOpeningController::class, 'updateApproveLabour'])->name('approveLabour.update');
Route::post('/updateAppointedLabour/{id}', [App\Http\Controllers\AppointedLabourOpeningController::class, 'updateAppointedLabour'])->name('appointLabour.update');
Route::get('/resignLabour', [App\Http\Controllers\AppointedLabourOpeningController::class, 'resighList'])->name('resignList');

// Investor(user)
// home

// Investor (Laboour Detail | Approve/show detail/sendback)
Route::get('labourApprove/{id}', [App\Http\Controllers\HomeController::class, 'labourApprove'])->name('labourApprove');
Route::get('labourIncreaseApprove/{id}', [App\Http\Controllers\HomeController::class, 'labourIncreaseApprove'])->name('labourIncreaseApprove');

Route::get('labourShow/{id}', [App\Http\Controllers\HomeController::class, 'labourShow'])->name('labourShow');
Route::patch('printLabourReply/{id}', [App\Http\Controllers\FormController::class, 'printLabourReply'])->name('labour.print');

//labour incrase show home blade
Route::get('labourSendBack/{id}', [App\Http\Controllers\HomeController::class, 'labourSendBack'])->name('labourSendBack');
Route::get('labourSendBack/edit/{id}', [App\Http\Controllers\HomeController::class, 'labourSendBackEdit'])->name('labourSendBack.edit');
Route::delete('labourSendBack/delete/{id}', [App\Http\Controllers\HomeController::class, 'labourSendBackDelete'])->name('labourSendBack.delete');
Route::post('labourSendBack/update/{id}', [App\Http\Controllers\HomeController::class, 'labourSendBackUpdate'])->name('labourSendBack.update');
Route::get('labourSendBack/reapply/{id}', [App\Http\Controllers\HomeController::class, 'labourSendBackReapply'])->name('labourSendBack.reapply');

Route::get('/appInvestorAttach/{id}', [App\Http\Controllers\HomeController::class, 'appInvestorAttach'])->name('appInvestorAttach');

//proposal not ajax data
Route::post('proposal/store', [App\Http\Controllers\ProposalController::class, 'storeEmployee'])->name('proposalStore.employee');

Route::get('labourIncreaseShow/{id}', [App\Http\Controllers\HomeController::class, 'labourIncreaseShow'])->name('labourIncreaseShow');
Route::get('increaseLabourSendBack/{id}', [App\Http\Controllers\HomeController::class, 'labourIncreaseSendback'])->name('increaseLabourSendBack');
Route::get('labourIncreaseSendBack/edit/{id}',[App\Http\Controllers\HomeController::class, 'labourIncreaseSendbackEdit'])->name('labourIncreaseSendBack.edit');
Route::post('labourIncreaseSendBack/update', [App\Http\Controllers\HomeController::class, 'labourIncreaseSendBackUpdate'])->name('labourIncreaseSendBack.update');
Route::delete('labourIncreaseSendBack/delete/{id}',[App\Http\Controllers\HomeController::class, 'labourIncreaseSendbackDestroy'])->name('labourIncreaseSendBack.destory');
Route::get('labourIncreaseApprove/{id}', [App\Http\Controllers\HomeController::class, 'labourIncreaseApprove'])->name('labourIncrease.approve');
Route::post('labourIncreaseSendBack/reapply/{id}', [App\Http\Controllers\HomeController::class, 'labourIncreaseSendBackReapply'])->name('labourIncreaseSendBack.reapply');
Route::get('printLabourIncreaseReply/{id}', [App\Http\Controllers\FormController::class, 'printLabourIncreaseReply'])->name('labourIncrease.print');

// Export/ Import
Route::get('/get_firstHscode', [App\Http\Controllers\ProposalController::class, 'get_firstHscode'])->name('get_firstHscode');
Route::get('/get_secHscode', [App\Http\Controllers\ProposalController::class, 'get_secHscode'])->name('get_secHscode');

// Machine with form 6

Route::post('/applyMachineForm6', [App\Http\Controllers\MachineController::class, 'applyMachineForm6'])->name('applyMachineForm6');
Route::get('/fetchMachine', [App\Http\Controllers\MachineController::class, 'fetchMachine'])->name('fetchMachine');
Route::get('/fetchBuildingMachine', [App\Http\Controllers\MachineController::class, 'fetchBuildingMachine'])->name('fetchBuildingMachine');
Route::post('/updateMachineForm6', [App\Http\Controllers\MachineController::class, 'updateMachineForm6'])->name('updateMachineForm6');

// machine with invoice
Route::get('/applyMachineWithInvoice', [App\Http\Controllers\MachineController::class, 'applyMachineWithInvoice'])->name('applyMachineWithInvoice');
Route::post('/submitMachineInvoice', [App\Http\Controllers\MachineController::class, 'submitMachineInvoice'])->name('submitMachineInvoice');
Route::get('/applyMachineWithInvoiceTax', [App\Http\Controllers\MachineController::class, 'applyMachineWithInvoiceTax'])->name('applyMachineWithInvoiceTax');

//apply machine import  with drawback ti
Route::get('/applyMachineDrawbackTI', [App\Http\Controllers\MachineController::class, 'applyMachineDrawbackTI'])->name('applyMachineDrawbackTI');
Route::post('/addMachineDrawback', [App\Http\Controllers\MachineController::class, 'addMachineDrawback'])->name('addMachineDrawback');
Route::get('/fetchMachineDrawback', [App\Http\Controllers\MachineController::class, 'fetchMachineDrawback'])->name('fetchMachineDrawback');
Route::post('/updateMachineDrawback', [App\Http\Controllers\MachineController::class, 'updateMachineDrawback'])->name('updateMachineDrawback');
Route::delete('/deleteMachineDrawback', [App\Http\Controllers\MachineController::class, 'deleteMachineDrawback'])->name('deleteMachineDrawback');

Route::get('/drawbackTIShow/{id}', [App\Http\Controllers\HomeController::class, 'drawbackTIShow'])->name('drawbackTIShow');
Route::get('/drawbackTISendbackShow/{id}', [App\Http\Controllers\HomeController::class, 'drawbackTISendbackShow'])->name('drawbackTISendbackShow');
Route::get('/drawbackTIApprove/{id}', [App\Http\Controllers\HomeController::class, 'drawbackTIApprove'])->name('drawbackTIApprove');

//apply machine import  with drawback ti
Route::get('/exportMachineDrawbackTI', [App\Http\Controllers\MachineController::class, 'exportMachineDrawbackTI'])->name('exportMachineDrawbackTI');

Route::post('/machineDrawbackTI', [App\Http\Controllers\MachineController::class, 'MachineDrawbackTI'])->name('MachineDrawbackTI');
Route::post('/exportDrawbackTIStore', [App\Http\Controllers\MachineController::class, 'exportDrawbackTIStore'])->name('exportDrawbackTI.store');

Route::get('/exportDrawbackTIShow/{id}', [App\Http\Controllers\HomeController::class, 'exportDrawbackTIShow'])->name('exportDrawbackTIShow');
Route::get('/drawbackTIExportSendbackShow/{id}', [App\Http\Controllers\HomeController::class, 'drawbackTIExportSendbackShow'])->name('drawbackTIExportSendbackShow');
Route::get('/exportDrawbackTIApprove/{id}', [App\Http\Controllers\HomeController::class, 'exportDrawbackTIApprove'])->name('exportDrawbackTIApprove');

// machine repair and return
Route::get('/applyRepairAndReturn', [App\Http\Controllers\MachineController::class, 'applyRepairAndReturn'])->name('applyRepairAndReturn');
Route::post('/submitRepairAndReturn', [App\Http\Controllers\MachineController::class, 'submitRepairAndReturn'])->name('submitRepairAndReturn');

// machine home blade
Route::get('machineForm6Show/{id}', [App\Http\Controllers\HomeController::class, 'machineForm6Show'])->name('machineForm6Show');
Route::get('machineForm6ReplyLetter/{id}', [App\Http\Controllers\HomeController::class, 'machineForm6ReplyLetter'])->name('machineForm6ReplyLetter');
Route::get('machineForm6SendBackShow/{id}', [App\Http\Controllers\HomeController::class, 'machineForm6SendBackShow'])->name('machineForm6SendBackShow');

Route::get('machineInvoiceShow/{id}', [App\Http\Controllers\HomeController::class, 'machineInvoiceShow'])->name('machineInvoiceShow');
Route::get('machineInvoiceSendBackShow/{id}', [App\Http\Controllers\HomeController::class, 'machineInvoiceSendBackShow'])->name('machineInvoiceSendBackShow');
Route::get('machineInvoiceReplyLetter/{id}', [App\Http\Controllers\HomeController::class, 'machineInvoiceReplyLetter'])->name('machineInvoiceReplyLetter');

// Machine Reexport
Route::get('reexportMachineShow/{id}', [App\Http\Controllers\HomeController::class, 'reexportMachineShow'])->name('reexportMachineShow');
Route::get('reexportMachineSendbackShow/{id}', [App\Http\Controllers\HomeController::class, 'reexportMachineSendbackShow'])->name('reexportMachineSendbackShow');
Route::post('reexportReapply/', [App\Http\Controllers\HomeController::class, 'reexportReapply'])->name('reexportReapply');
Route::get('reexportMachineReplyLetter/{id}', [App\Http\Controllers\HomeController::class, 'reexportMachineReplyLetter'])->name('reexportMachineReplyLetter');

// Machine return
Route::get('returnMachineShow/{id}', [App\Http\Controllers\HomeController::class, 'returnMachineShow'])->name('returnMachineShow');
Route::get('returnMachineSendbackShow/{id}', [App\Http\Controllers\HomeController::class, 'returnMachineSendbackShow'])->name('returnMachineSendbackShow');
Route::get('returnMachineReplyLetter/{id}', [App\Http\Controllers\HomeController::class, 'returnMachineReplyLetter'])->name('returnMachineReplyLetter');

// repair and return
Route::get('repairShow/{id}', [App\Http\Controllers\HomeController::class, 'repairShow'])->name('repairShow');
Route::get('repairReplyLetter/{id}', [App\Http\Controllers\HomeController::class, 'repairReplyLetter'])->name('repairReplyLetter');
Route::get('repairSendbackShow/{id}', [App\Http\Controllers\HomeController::class, 'repairSendbackShow'])->name('repairSendbackShow');

// Finished Good
Route::get('finishGoodShow/{id}', [App\Http\Controllers\HomeController::class, 'finishGoodShow'])->name('finishGoodShow');
Route::get('finishGoodReplyLetter/{id}', [App\Http\Controllers\HomeController::class, 'finishGoodReplyLetter'])->name('finishGoodReplyLetter');
Route::get('finishGoodSendbackShow/{id}', [App\Http\Controllers\HomeController::class, 'finishGoodSendbackShow'])->name('finishGoodSendbackShow');
Route::post('finishGoodReapply', [App\Http\Controllers\HomeController::class, 'finishGoodReapply'])->name('finishGoodReapply');

// machine print
Route::get('printMachineForm6/{id}', [App\Http\Controllers\FormController::class, 'printMachineForm6'])->name('machineForm6.print');
Route::get('printMachineInvoice/{id}', [App\Http\Controllers\FormController::class, 'printMachineInvoice'])->name('machineInvoice.print');
Route::get('printMachineReexport/{id}', [App\Http\Controllers\FormController::class, 'printMachineReexport'])->name('machineReexport.print');
Route::get('printMachineReturn/{id}', [App\Http\Controllers\FormController::class, 'printMachineReturn'])->name('machineReturn.print');
Route::get('printMachineAmend/{id}', [App\Http\Controllers\FormController::class, 'printMachineAmend'])->name('machineAmend.print');

Route::get('/printDrawBackTI/{id}', [App\Http\Controllers\FormController::class, 'printDrawBackTI'])->name('drawBack.print');
Route::get('/printDrawBackTIExport/{id}', [App\Http\Controllers\FormController::class, 'printDrawBackTIExport'])->name('exportDrawBack.print');

Route::get('printRepairAndReturn/{id}', [App\Http\Controllers\FormController::class, 'printRepairAndReturn'])->name('repair.print');

// Annual Raw Material with form 6
Route::get('/applyAnnualRaw/{id}', [App\Http\Controllers\RawController::class, 'applyAnnualRaw'])->name('applyAnnualRaw');
Route::get('/fetchRawForm6', [App\Http\Controllers\RawController::class, 'fetchRawForm6'])->name('fetchRawForm6');
Route::post('/updateRawForm6', [App\Http\Controllers\RawController::class, 'updateRawForm6'])->name('updateRawForm6');
Route::post('/addRawForm6', [App\Http\Controllers\RawController::class, 'addRawForm6'])->name('addRawForm6');
Route::delete('/deleteRawForm6', [App\Http\Controllers\RawController::class, 'deleteRawForm6'])->name('deleteRawForm6');
Route::post('/submitAnnualRaw', [App\Http\Controllers\RawController::class, 'submitAnnualRaw'])->name('submitAnnualRaw');
Route::get('/fetchSendbackRawAnForm6/{id}', [App\Http\Controllers\HomeController::class, 'fetchSendbackRawAnForm6'])->name('fetchSendbackRawAnForm6');
Route::post('/editSendbackRawAnForm6', [App\Http\Controllers\HomeController::class, 'editSendbackRawAnForm6'])->name('editSendbackRawAnForm6');

// Annual raw materials with tax
Route::get('/fetchSpecificProduct', [App\Http\Controllers\RawController::class, 'fetchSpecificProduct'])->name('fetchSpecificProduct');
Route::post('/addSpecificProduct', [App\Http\Controllers\RawController::class, 'addSpecificProduct'])->name('addSpecificProduct');
Route::get('/editSpecificProduct', [App\Http\Controllers\RawController::class, 'editSpecificProduct'])->name('editSpecificProduct');
Route::post('/updateSpecificProduct', [App\Http\Controllers\RawController::class, 'updateSpecificProduct'])->name('updateSpecificProduct');
Route::delete('/deleteSpecificProduct', [App\Http\Controllers\RawController::class, 'deleteSpecificProduct'])->name('deleteSpecificProduct');

// annual raw with invoice (tax exempted)
Route::get('/applyRawWithInvoice', [App\Http\Controllers\RawController::class, 'applyRawWithInvoice'])->name('applyRawWithInvoice');
Route::post('/submitRawInvoice', [App\Http\Controllers\RawController::class, 'submitRawInvoice'])->name('submitRawInvoice');

// annual raw with invoice (tax)
Route::get('/applyRawWithInvoiceTax', [App\Http\Controllers\RawController::class, 'applyRawWithInvoiceTax'])->name('applyRawWithInvoiceTax');
Route::post('/submitRawInvoiceTax', [App\Http\Controllers\RawController::class, 'submitRawInvoiceTax'])->name('submitRawInvoiceTax');

// Initial Raw Material with form 6
Route::get('/applyInitialRawForm6', [App\Http\Controllers\RawController::class, 'applyInitialRawForm6'])->name('applyInitialRawForm6');
Route::get('/fetchInitialRaw', [App\Http\Controllers\RawController::class, 'fetchInitialRaw'])->name('fetchInitialRaw');
Route::get('/editInitailRaw', [App\Http\Controllers\RawController::class, 'editInitailRaw'])->name('editInitailRaw');
Route::post('/updateInitailRawForm6', [App\Http\Controllers\RawController::class, 'updateInitailRawForm6'])->name('updateInitailRawForm6');
Route::post('/submitInitialRawForm6', [App\Http\Controllers\RawController::class, 'submitInitialRawForm6'])->name('submitInitialRawForm6');

//finished good
Route::get('/applyFinishedGood', [App\Http\Controllers\RawController::class, 'applyFinishedGood'])->name('applyFinishedGood');
Route::post('/submitFinishedGood', [App\Http\Controllers\RawController::class, 'submitFinishedGood'])->name('submitFinishedGood');

// Export/ Import Ammend
// Reexport raw
Route::get('/applyReexportRaw', [App\Http\Controllers\RawController::class, 'applyReexportRaw'])->name('applyReexportRaw');
Route::post('/submitReexportRaw', [App\Http\Controllers\RawController::class, 'submitReexportRaw'])->name('submitReexportRaw');

// Reexport machine
Route::get('/applyReexportMachine', [App\Http\Controllers\MachineController::class, 'applyReexportMachine'])->name('applyReexportMachine');
Route::post('/submitReexportMachine', [App\Http\Controllers\MachineController::class, 'submitReexportMachine'])->name('submitReexportMachine');

// Return to proposal balance of machinery (tax exempt)
Route::get('/applyReturnMachine', [App\Http\Controllers\MachineController::class, 'applyReturnMachine'])->name('applyReturnMachine');
Route::post('/submitReturnMachine', [App\Http\Controllers\MachineController::class, 'submitReturnMachine'])->name('submitReturnMachine');

// Return to proposal balance of raw taxexempt
Route::get('/applyReturnRaw', [App\Http\Controllers\RawController::class, 'applyReturnRaw'])->name('applyReturnRaw');

// submit return raw (tax exempt/ tax)
Route::post('/submitReturnRaw', [App\Http\Controllers\RawController::class, 'submitReturnRaw'])->name('submitReturnRaw');

// Machine Proposal List Amend
Route::get('/proposalMachineAmend', [App\Http\Controllers\AmendmentController::class, 'proposalMachineAmend'])->name('proposalMachineAmend');
Route::post('/submitMachineAmend', [App\Http\Controllers\AmendmentController::class, 'submitMachineAmend'])->name('submitMachineAmend');
Route::get('/approvedMachineAmend', [App\Http\Controllers\AmendmentController::class, 'approvedMachineAmend'])->name('approvedMachineAmend');

Route::get('/fetchMachineAmendList', [App\Http\Controllers\AmendmentController::class, 'fetchMachineAmendList'])->name('fetchMachineAmendList');
Route::post('/addMachineAmendList', [App\Http\Controllers\AmendmentController::class, 'addMachineAmendList'])->name('addMachineAmendList');
Route::get('/editMachineAmendList', [App\Http\Controllers\AmendmentController::class, 'editMachineAmendList'])->name('editMachineAmendList');
Route::post('/updateMachineAmendList', [App\Http\Controllers\AmendmentController::class, 'updateMachineAmendList'])->name('updateMachineAmendList');
Route::delete('/deleteMachineAmendList', [App\Http\Controllers\AmendmentController::class, 'deleteMachineAmendList'])->name('deleteMachineAmendList');

Route::get('machineAmendShow/{id}', [App\Http\Controllers\HomeController::class, 'machineAmendShow'])->name('machineAmendShow');
Route::get('machineAmendSendbackShow/{id}', [App\Http\Controllers\HomeController::class, 'machineAmendSendbackShow'])->name('machineAmendSendbackShow');
Route::get('machineAmendReplyLetter/{id}', [App\Http\Controllers\HomeController::class, 'machineAmendReplyLetter'])->name('machineAmendReplyLetter');

Route::post('itemAmendReapply', [App\Http\Controllers\HomeController::class, 'itemAmendReapply'])->name('itemAmendReapply');

Route::get('rawAmendShow/{id}', [App\Http\Controllers\HomeController::class, 'rawAmendShow'])->name('rawAmendShow');
Route::get('rawAmendSendbackShow/{id}', [App\Http\Controllers\HomeController::class, 'rawAmendSendbackShow'])->name('rawAmendSendbackShow');
Route::get('rawAmendReplyLetter/{id}', [App\Http\Controllers\HomeController::class, 'rawAmendReplyLetter'])->name('rawAmendReplyLetter');

// raw home blade
Route::get('rawForm6Show/{id}', [App\Http\Controllers\HomeController::class, 'rawForm6Show'])->name('rawForm6Show');
Route::get('rawForm6ReplyLetter/{id}', [App\Http\Controllers\HomeController::class, 'rawForm6ReplyLetter'])->name('rawForm6ReplyLetter');
Route::get('rawForm6SendBackShow/{id}', [App\Http\Controllers\HomeController::class, 'rawForm6SendBackShow'])->name('rawForm6SendBackShow');

// raw inovice (tax exempted)
Route::get('rawInvoiceShow/{id}', [App\Http\Controllers\HomeController::class, 'rawInvoiceShow'])->name('rawInvoiceShow');
Route::get('rawInvoiceSendBackShow/{id}', [App\Http\Controllers\HomeController::class, 'rawInvoiceSendBackShow'])->name('rawInvoiceSendBackShow');
Route::post('rawInvoiceReapply', [App\Http\Controllers\HomeController::class, 'rawInvoiceReapply'])->name('rawInvoiceReapply');
Route::get('rawInvoiceReplyLetter/{id}', [App\Http\Controllers\HomeController::class, 'rawInvoiceReplyLetter'])->name('rawInvoiceReplyLetter');

// annual raw tax
Route::get('annualRawTaxShow/{id}', [App\Http\Controllers\HomeController::class, 'annualRawTaxShow'])->name('annualRawTaxShow');
Route::get('anRawTaxReplyLetter/{id}', [App\Http\Controllers\HomeController::class, 'anRawTaxReplyLetter'])->name('anRawTaxReplyLetter');

// annual raw invoice (tax)
Route::get('rawInvoiceTaxShow/{id}', [App\Http\Controllers\HomeController::class, 'rawInvoiceTaxShow'])->name('rawInvoiceTaxShow');
Route::get('rawInvoiceTaxReplyLetter/{id}', [App\Http\Controllers\HomeController::class, 'rawInvoiceTaxReplyLetter'])->name('rawInvoiceTaxReplyLetter');

// initial raw form 6
Route::get('initialRawForm6Show/{id}', [App\Http\Controllers\HomeController::class, 'initialRawForm6Show'])->name('initialRawForm6Show');
Route::get('initialRawForm6ReplyLetter/{id}', [App\Http\Controllers\HomeController::class, 'initialRawForm6ReplyLetter'])->name('initialRawForm6ReplyLetter');
Route::get('initialRawForm6SendBackShow/{id}', [App\Http\Controllers\HomeController::class, 'initialRawForm6SendBackShow'])->name('initialRawForm6SendBackShow');

// Raw Reexport
Route::get('reexportRawShow/{id}', [App\Http\Controllers\HomeController::class, 'reexportRawShow'])->name('reexportRawShow');
Route::get('reexportRawSendbackShow/{id}', [App\Http\Controllers\HomeController::class, 'reexportRawSendbackShow'])->name('reexportRawSendbackShow');
Route::get('reexportRawReplyLetter/{id}', [App\Http\Controllers\HomeController::class, 'reexportRawReplyLetter'])->name('reexportRawReplyLetter');

// Raw return
Route::get('returnRawShow/{id}', [App\Http\Controllers\HomeController::class, 'returnRawShow'])->name('returnRawShow');
Route::get('returnRawSendbackShow/{id}', [App\Http\Controllers\HomeController::class, 'returnRawSendbackShow'])->name('returnRawSendbackShow');
Route::get('returnRawReplyLetter/{id}', [App\Http\Controllers\HomeController::class, 'returnRawReplyLetter'])->name('returnRawReplyLetter');

// raw print
Route::get('printRawForm6/{id}', [App\Http\Controllers\FormController::class, 'printRawForm6'])->name('rawForm6.print');
Route::get('printRawInvoice/{id}', [App\Http\Controllers\FormController::class, 'printRawInvoice'])->name('rawInvoice.print');
Route::get('printAnnualRawTax/{id}', [App\Http\Controllers\FormController::class, 'printAnnualRawTax'])->name('annualRawTax.print');
Route::get('printInitialRaw/{id}', [App\Http\Controllers\FormController::class, 'printInitialRaw'])->name('initialRaw.print');
Route::get('printRawReexport/{id}', [App\Http\Controllers\FormController::class, 'printRawReexport'])->name('rawReexport.print');
Route::get('printRawReturn/{id}', [App\Http\Controllers\FormController::class, 'printRawReturn'])->name('rawReturn.print');
Route::get('printRawAmend/{id}', [App\Http\Controllers\FormController::class, 'printRawAmend'])->name('rawAmend.print');
Route::get('printFinishGood/{id}', [App\Http\Controllers\FormController::class, 'printFinishGood'])->name('finishGood.print');

//inspection
Route::get('constructionPeriod', [App\Http\Controllers\InspectionController::class, 'constructionPeriod'])->name('constructionPeriod');
Route::post('storeConstructionPeriod', [App\Http\Controllers\InspectionController::class, 'storeConstructionPeriod'])->name('storeConstructionPeriod');

// foreign capital extend
Route::get('/appDetailForeignCapitalExtend/{id}/{formId}', [App\Http\Controllers\AdminController::class, 'appDetailForeignCapitalExtend'])->name('appDetailForeignCapitalExtend');
Route::get('foreignCapital', [App\Http\Controllers\AmendmentController::class, 'foreignCapital'])->name('foreignCapital');
Route::post('foreignCapitalStore', [App\Http\Controllers\AmendmentController::class, 'foreignCapitalStore'])->name('foreignCapitalStore');
Route::get('/foreignCapitalExtendShow/{id}', [App\Http\Controllers\HomeController::class, 'foreignCapitalExtendShow'])->name('foreignCapitalExtendShow');
Route::get('/foreignCapitalExtendSendback/{id}', [App\Http\Controllers\HomeController::class, 'foreignCapitalExtendSendback'])->name('foreignCapitalExtendSendback');
Route::get('/foreignCapitalExtendApprove/{id}', [App\Http\Controllers\HomeController::class, 'foreignCapitalExtendApprove'])->name('foreignCapitalExtendApprove');
Route::get('printForeignCapitalExtend/{id}', [App\Http\Controllers\FormController::class, 'printForeignCapitalExtend'])->name('printForeignCapitalExtend');

Route::controller(FinanceController::class)->group(function () {
    //approval for loan
    Route::get('loanApproval', 'loanApproval')->name('loanApproval');
    Route::post('loanApprovalStore', 'loanApprovalStore')->name('loanApprovalStore');
    Route::get('/getLoan', 'getLoan')->name('getLoan');

    // re-investment within one year
    Route::get('/applyReinvestment', 'applyReinvestment')->name('applyReinvestment');
    Route::post('/submitReinvestment', 'submitReinvestment')->name('submitReinvestment');

    // amend land lease contract
    Route::get('/landLeaseContract', 'landLeaseContract')->name('landLeaseContract');
    Route::post('/submitlandLeaseContract', 'submitlandLeaseContract')->name('submitlandLeaseContract');
    Route::get('/searchLand', 'searchLand')->name('searchLand');

    // building save with land id
    Route::post('addBuilding', 'addBuilding')->name('addBuilding');
    Route::get('/getBuilding', 'getBuilding')->name('getBuilding');
    Route::delete('/deleteBuilding', 'deleteBuilding')->name('deleteBuilding');

    //investment plan change
    Route::get('investmentPlanChange', 'investmentPlanChange')->name('investmentPlanChange');
    Route::post('investmentPlanChangeStore', 'investmentPlanChangeStore')->name('investmentPlanChangeStore');

    //foreign currency transfer
    Route::get('foreignCurrencyTransfer', 'foreignCurrencyTransfer')->name('foreignCurrencyTransfer');
    Route::post('foreignCurrencyTransferStore', 'foreignCurrencyTransferStore')->name('foreignCurrencyTransferStore');

    // apply sub-lease land
    Route::get('/subLeaseLandShow', 'subLeaseLandShow')->name('subLeaseLandShow');
    Route::get('/subLeaseLandDetail/{id}', 'subLeaseLandDetail')->name('subLeaseLandDetail');
    Route::get('/subLeaseLand', 'subLeaseLand')->name('subLeaseLand');
    Route::get('/searchSubLeaseLand', 'searchSubLeaseLand')->name('searchSubLeaseLand');
    Route::post('/submitSubLeaseLand', 'submitSubLeaseLand')->name('submitSubLeaseLand');

    // amend land contract
    Route::get('/amendContract', 'amendContract')->name('amendContract');
    Route::post('/submitAmendContract', 'submitAmendContract')->name('submitAmendContract');

    //foreign currency budget year info ajax
    Route::post('budgetYearAdd', 'budgetYearAdd')->name('budgetYearAdd');
    Route::get('budgetYearGet', 'budgetYearGet')->name('budgetYearGet');
    Route::delete('budgetYearDelete', 'budgetYearDelete')->name('budgetYearDelete');

    //fund repatriation information ajax
    Route::post('fundAdd', 'fundAdd')->name('fundAdd');
    Route::get('fundInfoGet', 'fundInfoGet')->name('fundInfoGet');
    Route::delete('fundDelete', 'fundDelete')->name('fundDelete');
});

Route::controller(HomeController::class)->group(function () {
    //apporval for loan
    Route::get('/loanApprovalShow/{id}', 'loanApprovalShow')->name('loanApprovalShow');
    Route::get('/loanApprovalSendback/{id}', 'loanApprovalSendback')->name('loanApprovalSendback');
    Route::get('/loanApprovalApprove/{id}', 'loanApprovalApprove')->name('loanApprovalApprove');

    // reinvest profit
    Route::get('/reinvestShow/{id}', 'reinvestShow')->name('reinvestShow');
    Route::get('/reinvestSendbackShow/{id}', 'reinvestSendbackShow')->name('reinvestSendbackShow');
    Route::get('/reinvestRpLetter/{id}', 'reinvestRpLetter')->name('reinvestRpLetter');

    // land lease contract
    Route::get('/landContractShow/{id}', 'landContractShow')->name('landContractShow');
    Route::get('/landContractSendbackShow/{id}', 'landContractSendbackShow')->name('landContractSendbackShow');
    Route::post('/landContractReapply/{id}', 'landContractReapply')->name('landContractReapply');
    Route::get('/landContractRpLetter/{id}', 'landContractRpLetter')->name('landContractRpLetter');

    // amend/increase product
    Route::get('/amendProductShow/{id}', 'amendProductShow')->name('amendProductShow');
    Route::get('/amendProductSendbackShow/{id}', 'amendProductSendbackShow')->name('amendProductSendbackShow');
    Route::get('/amendProductRpLetter/{id}', 'amendProductRpLetter')->name('amendProductRpLetter');

    Route::post('/itemReApply/{id}', 'itemReApply')->name('itemReApply');
    Route::post('/exportImportReApply/{id}', 'exportImportReApply')->name('exportImportReApply');

    // land lease contract
    Route::get('/changeBusinessSystemShow/{id}', 'changeBusinessSystemShow')->name('changeBusinessSystemShow');
    Route::get('/businessSystemSendbackShow/{id}', 'businessSystemSendbackShow')->name('businessSystemSendbackShow');
    Route::get('/businessSystemRpLetter/{id}', 'businessSystemRpLetter')->name('businessSystemRpLetter');

    // land lease contract
    Route::get('/amendContractShow/{id}', 'amendContractShow')->name('amendContractShow');
    Route::get('/amendContractSendbackShow/{id}', 'amendContractSendbackShow')->name('amendContractSendbackShow');
    Route::post('/amendContractReapply/{id}', 'amendContractReapply')->name('amendContractReapply');
    Route::get('/amendContractRpLetter/{id}', 'amendContractRpLetter')->name('amendContractRpLetter');

    //investment capital amend
    Route::get('/investmentCapitalShow/{id}', 'investmentCapitalShow')->name('investmentCapitalShow');
    Route::get('/investmentCapitalSendback/{id}', 'investmentCapitalSendback')->name('investmentCapitalSendback');
    Route::get('/investmentCapitalApprove/{id}', 'investmentCapitalApprove')->name('investmentCapitalApprove');

    //investment plan change
    Route::get('/investmentPlanChangeShow/{id}', 'investmentPlanChangeShow')->name('investmentPlanChangeShow');
    Route::get('/investmentPlanChangeSendback/{id}', 'investmentPlanChangeSendback')->name('investmentPlanChangeSendback');
    Route::get('/investmentPlanChangeApprove/{id}', 'investmentPlanChangeApprove')->name('investmentPlanChangeApprove');

    //foreign currency transfer
    Route::get('/foreignCurrencyTransferShow/{id}', 'foreignCurrencyTransferShow')->name('foreignCurrencyTransferShow');
    Route::get('/foreignCurrencyTransferSendback/{id}', 'foreignCurrencyTransferSendback')->name('foreignCurrencyTransferSendback');
    Route::get('/foreignCurrencyTransferApprove/{id}', 'foreignCurrencyTransferApprove')->name('foreignCurrencyTransferApprove');

    Route::get('/invoiceAmendShow/{id}', 'invoiceAmendShow')->name('invoiceAmendShow');
    Route::get('/invoiceAmendReplyLetter/{id}', 'invoiceAmendReplyLetter')->name('invoiceAmendReplyLetter');
    Route::get('/invoiceAmendSendbackShow/{id}', 'invoiceAmendSendbackShow')->name('invoiceAmendSendbackShow');
});

Route::controller(AmendmentController::class)->group(function () {
    // increase/ amend product
    Route::get('/amendProduct', 'amendProduct')->name('amendProduct');
    Route::post('/submitAmendProduct', 'submitAmendProduct')->name('submitAmendProduct');

    Route::post('addProductAmend', 'addProductAmend')->name('addProductAmend');
    Route::get('/editProductAmend', 'editProductAmend')->name('editProductAmend');
    Route::post('/updateProductAmend', 'updateProductAmend')->name('updateProductAmend');
    Route::delete('/deleteProductAmend', 'deleteProductAmend')->name('deleteProductAmend');
    Route::get('/fetchProductAmend', 'fetchProductAmend')->name('fetchProductAmend');

    Route::post('addIncreaseRaw', 'addIncreaseRaw')->name('addIncreaseRaw');
    Route::get('/editIncreaseRaw', 'editIncreaseRaw')->name('editIncreaseRaw');
    Route::post('/updateIncreaseRaw', 'updateIncreaseRaw')->name('updateIncreaseRaw');
    Route::delete('/deleteIncreaseRaw', 'deleteIncreaseRaw')->name('deleteIncreaseRaw');
    Route::get('/fetchIncreaseRaw', 'fetchIncreaseRaw')->name('fetchIncreaseRaw');

    Route::get('/rawAmendTaxExempt', 'rawAmendTaxExempt')->name('rawAmendTaxExempt');
    Route::get('/rawAmendTax', 'rawAmendTax')->name('rawAmendTax');
    Route::post('/submitRawAmend', 'submitRawAmend')->name('submitRawAmend');

    Route::get('/searchRawBalance', 'searchRawBalance')->name('searchRawBalance');
    Route::post('addRawBalance', 'addRawBalance')->name('addRawBalance');
    Route::get('/editRawBalance', 'editRawBalance')->name('editRawBalance');
    Route::post('/updateRawBalance', 'updateRawBalance')->name('updateRawBalance');
    Route::delete('/deleteRawBalance', 'deleteRawBalance')->name('deleteRawBalance');
    Route::get('/fetchRawBalance', 'fetchRawBalance')->name('fetchRawBalance');

    // change type of business
    Route::get('/changeBusinessShow/{id}', 'changeBusinessShow')->name('changeBusinessShow');
    Route::get('/changeBusinessSendbackShow/{id}', 'changeBusinessSendbackShow')->name('changeBusinessSendbackShow');
    Route::get('/changeBusinessRpLetter/{id}', 'changeBusinessRpLetter')->name('changeBusinessRpLetter');

    // change type of business
    Route::get('/changeBusinessShow/{id}', 'changeBusinessShow')->name('changeBusinessShow');

    // change business system
    Route::get('/changeBusinessSystem', 'changeBusinessSystem')->name('changeBusinessSystem');
    Route::post('/submitChangeBusinessSystem', 'submitChangeBusinessSystem')->name('submitChangeBusinessSystem');
    Route::get('/fetchProductRatio', 'fetchProductRatio')->name('fetchProductRatio');
    Route::get('/editProductRatio', 'editProductRatio')->name('editProductRatio');
    Route::post('/updateProductRatio', 'updateProductRatio')->name('updateProductRatio');

    //investment capital increase/decrease
    Route::get('investmentCapital', 'investmentCapital')->name('investmentCapital');
    Route::post('investmentCapitalStore', 'investmentCapitalStore')->name('investmentCapitalStore');

    // Invoide Amend
    Route::get('/invoiceAmend', 'invoiceAmend')->name('invoiceAmend');
    Route::post('/updateInvoiceAmend', 'updateInvoiceAmend')->name('updateInvoiceAmend');
    Route::post('/submitInvoiceAmend', 'submitInvoiceAmend')->name('submitInvoiceAmend');
});

Route::get('/appDetailInvestmentCapitalChange/{id}/{formId}', [App\Http\Controllers\AdminController::class, 'appDetailInvestmentCapitalChange'])->name('appDetailInvestmentCapitalChange');

//construction period renewal
Route::controller(InspectionController::class)->group(function () {
    Route::get('constructionPeriodRenew', 'constructionPeriodRenew')->name('constructionPeriodRenew');
    Route::post('constructionPeriodRenewStore', 'constructionPeriodRenewStore')->name('constructionPeriodRenewStore');
});
Route::controller(HomeController::class)->group(function () {
    Route::get('/constructionPeriodRenewShow/{id}', 'constructionPeriodRenewShow')->name('constructionPeriodRenewShow');
    Route::get('/constructionPeriodRenewSendback/{id}', 'constructionPeriodRenewSendback')->name('constructionPeriodRenewSendback');
    Route::get('/constructionPeriodRenewApprove/{id}', 'constructionPeriodRenewApprove')->name('constructionPeriodRenewApprove');
});
Route::get('/appDetailConstructionPeriodRenew/{id}/{formId}', [App\Http\Controllers\AdminController::class, 'appDetailConstructionPeriodRenew'])->name('appDetailConstructionPeriodRenew');

//commercial date
Route::get('/applyCommercialDate', [App\Http\Controllers\InspectionController::class, 'applyCommercialDate'])->name('applyCommercialDate');
Route::post('/submitCommercialDate', [App\Http\Controllers\InspectionController::class, 'submitCommercialDate'])->name('submitCommercialDate');

Route::get('/commercialDateShow/{id}', [App\Http\Controllers\HomeController::class, 'commercialDateShow'])->name('commercialDateShow');
Route::get('/commercialDateSendbackShow/{id}', [App\Http\Controllers\HomeController::class, 'commercialDateSendbackShow'])->name('commercialDateSendbackShow');
Route::get('/commercialDateRpLetter/{id}', [App\Http\Controllers\HomeController::class, 'commercialDateRpLetter'])->name('commercialDateRpLetter');

//construction period exted
Route::get('/constructionExtendShow/{id}', [App\Http\Controllers\InspectionController::class, 'constructionExtendShow'])->name('constructionExtendShow');
Route::get('/constructionExtendSendback/{id}', [App\Http\Controllers\InspectionController::class, 'constructionExtendSendback'])->name('constructionExtendSendback');
Route::get('/constructionExtendApprove/{id}', [App\Http\Controllers\InspectionController::class, 'constructionExtendApprove'])->name('constructionExtendApprove');
Route::post('/inspectionUpdate/{id}', [App\Http\Controllers\HomeController::class, 'inspectionUpdate'])->name('inspectionUpdate');
Route::get('printConstructionExtend/{id}', [App\Http\Controllers\InspectionController::class, 'printConstructionExtend'])->name('constructionExtend.print');
Route::get('printConstructionAmendCard/{id}', [App\Http\Controllers\InspectionController::class, 'printConstructionAmendCard'])->name('constructionAmend.print');

// temporary stop business
Route::get('/temporaryStopEnterprise', [App\Http\Controllers\InspectionController::class, 'temporaryStopEnterprise'])->name('temporaryStopEnterprise');
Route::post('/submitTemporaryStop', [App\Http\Controllers\InspectionController::class, 'submitTemporaryStop'])->name('submitTemporaryStop');

Route::get('/temporaryStopEnterpriseShow/{id}', [App\Http\Controllers\HomeController::class, 'temporaryStopEnterpriseShow'])->name('temporaryStopEnterpriseShow');
Route::get('/temporaryStopSendbackShow/{id}', [App\Http\Controllers\HomeController::class, 'temporaryStopSendbackShow'])->name('temporaryStopSendbackShow');
Route::post('/temporaryStopReapply', [App\Http\Controllers\HomeController::class, 'temporaryStopReapply'])->name('temporaryStopReapply');
Route::get('/temporaryStopRpLetter/{id}', [App\Http\Controllers\HomeController::class, 'temporaryStopRpLetter'])->name('temporaryStopRpLetter');

// proposal machine
//Route::get('/proposalMachine', [App\Http\Controllers\ProposalController::class, 'proposalMachine'])->name('proposalMachine');

Route::apiResource('machine', App\Http\Controllers\ProposalMachineController::class)->except('update');
Route::apiResource('raw', App\Http\Controllers\ProposalRawController::class)->except('update');

Route::get('/getQtyAmends', [App\Http\Controllers\ProposalController::class, 'getQtyAmends'])->name('proposal.getQtyAmends');

// Prodcut proposal
Route::post('addProposalProduct', [App\Http\Controllers\ProposalController::class, 'addProposalProduct'])->name('proposal.addProduct');
Route::get('editProposalProduct', [App\Http\Controllers\ProposalController::class, 'editProposalProduct'])->name('editProposalProduct');
Route::post('/updateProposalProduct', [App\Http\Controllers\ProposalController::class, 'updateProposalProduct'])->name('updateProposalProduct');
Route::delete('/deleteProposalProduct', [App\Http\Controllers\ProposalController::class, 'deleteProposalProduct'])->name('proposal.deleteProduct');

Route::get('/fetchProduct', [App\Http\Controllers\ProposalController::class, 'fetchProduct'])->name('proposal.fetchProduct');

Route::get('/fetchLocalProduct', [App\Http\Controllers\ProposalController::class, 'fetchLocalProduct'])->name('proposal.fetchLocalProduct');

Route::post('addReinvest', [App\Http\Controllers\ProfileController::class, 'addReinvest'])->name('proposal.addReinvest');
Route::delete('/deleteReinvest', [App\Http\Controllers\ProfileController::class, 'deleteReinvest'])->name('proposal.deleteReinvest');
Route::get('/fetchReinvest', [App\Http\Controllers\ProfileController::class, 'fetchReinvest'])->name('proposal.fetchReinvest');

// Transfer Currency
Route::post('createProfitTransfer', [App\Http\Controllers\ProfileController::class, 'createProfitTransfer'])->name('proposal.createProfitTransfer');
Route::get('/getProfitTransfers', [ProfileController::class, 'getProfitTransfers'])->name('proposal.getProfitTransfers');
Route::delete('/deleteProfitTransfer', [ProfileController::class, 'deleteProfitTransfer'])->name('proposal.deleteProfitTransfer');

// land amend
Route::get('/changeLocationofInv', [App\Http\Controllers\AmendmentController::class, 'changeLocationofInv'])->name('changeLocationofInv');
Route::get('/showByLandtype', [App\Http\Controllers\AmendmentController::class, 'showByLandtype'])->name('showByLandtype');
Route::post('/submitChangeLocationofInv', [App\Http\Controllers\AmendmentController::class, 'submitChangeLocationofInv'])->name('submitChangeLocationofInv');

Route::post('/addBuildingAmend', [App\Http\Controllers\AmendmentController::class, 'addBuildingAmend'])->name('addBuildingAmend');
Route::delete('/deleteBuildingAmend', [App\Http\Controllers\AmendmentController::class, 'deleteBuildingAmend'])->name('deleteBuildingAmend');
Route::get('/fetchBuildingAmend', [App\Http\Controllers\AmendmentController::class, 'fetchBuildingAmend'])->name('fetchBuildingAmend');

Route::get('/changeLocationOfInvShow/{id}', [App\Http\Controllers\HomeController::class, 'changeLocationOfInvShow'])->name('changeLocationOfInvShow');
Route::get('/changeLocationOfInvSendbackShow/{id}', [App\Http\Controllers\HomeController::class, 'changeLocationOfInvSendbackShow'])->name('changeLocationOfInvSendbackShow');
Route::post('/changeLocOfInvReapply', [App\Http\Controllers\HomeController::class, 'changeLocOfInvReapply'])->name('changeLocOfInvReapply');
Route::get('/changeLocationOfInvRpLetter/{id}', [App\Http\Controllers\HomeController::class, 'changeLocationOfInvRpLetter'])->name('changeLocationOfInvRpLetter');

Route::get('/get-getindiinvestperiod/{investperiod}', [App\Http\Controllers\ProposalController::class, 'getindiinvestperiod'])->name('getindiinvestperiod');
Route::post('addInvPeriod', [App\Http\Controllers\ProposalController::class, 'addInvPeriod'])->name('addInvPeriod');
Route::delete('/deleteInvPeriod', [App\Http\Controllers\ProposalController::class, 'deleteInvPeriod'])->name('deleteInvPeriod');
Route::get('/fetchInvPeriod', [App\Http\Controllers\ProposalController::class, 'fetchInvPeriod'])->name('fetchInvPeriod');

Route::controller(FormController::class)->group(function () {
    // print change loc of investment
    Route::get('/printChangeLocOfInv/{id}', 'printChangeLocOfInv')->name('printChangeLocOfInv');

    Route::get('/printChangeLocOfInvAmend/{id}', 'printChangeLocOfInvAmend')->name('printChangeLocOfInvAmend');

    // print commercial date
    Route::get('/printCommercialDate/{id}', 'printCommercialDate')->name('printCommercialDate');

    // print temporary stop enterprise
    Route::get('/printTemporaryStopEnterprise/{id}', 'printTemporaryStopEnterprise')->name('printTemporaryStopEnterprise');

    // print reinvest profit
    Route::get('/printReinvestProfit/{id}', 'printReinvestProfit')->name('printReinvestProfit');

    // print loan approval
    Route::get('/printLoanApproval/{id}', 'printLoanApproval')->name('printLoanApproval');

    // print land contract
    Route::get('/printLandLeaseContract/{id}', 'printLandLeaseContract')->name('printLandLeaseContract');

    // print amend product
    Route::get('/printAmendProduct/{id}', 'printAmendProduct')->name('printAmendProduct');

    // print change type of business
    Route::get('/printChangeTypeOfBusiness/{id}', 'printChangeTypeOfBusiness')->name('printChangeTypeOfBusiness');

    // print change business sytem
    Route::get('/printChangeBusinessSystem/{id}', 'printChangeBusinessSystem')->name('printChangeBusinessSystem');

    // print amend contract
    Route::get('/printAmendContract/{id}', 'printAmendContract')->name('printAmendContract');

    // print construction period renew
    Route::get('printConstructionPeriodRenew/{id}', 'printConstructionPeriodRenew')->name('printConstructionPeriodRenew');

    //print investment plan change
    Route::get('printInvestmentPlanChange/{id}', 'printInvestmentPlanChange')->name('printInvestmentPlanChange');

    //print foreign currency transfer
    Route::get('printForeignCurrencyTransfer/{id}', 'printForeignCurrencyTransfer')->name('printForeignCurrencyTransfer');

    //print investment capital change
    Route::get('printInvestmentCapital/{id}', 'printInvestmentCapital')->name('printInvestmentCapital');

    //print increase investment period
    Route::get('printIncreaseInvPeriod/{id}', 'printIncreaseInvPeriod')->name('printIncreaseInvPeriod');

    // print invoice amend
    Route::get('printInvoiceAmend/{id}', 'printInvoiceAmend')->name('invoiceAmend.print');
});

// Admin
Route::get('/admin', function () {
    if (Auth::guard('admin')->check()) {
        return redirect('/dashboard');
    } else {
        return view('authAdmin.login');
    }

    //return view('authAdmin.login');
});

Route::post('/login/admin', [App\Http\Controllers\AuthAdmin\LoginController::class, 'adminLogin'])->name('adminlogin');
Route::get('/admin/logout', [App\Http\Controllers\AuthAdmin\LoginController::class, 'logout'])->name('admin.logout');
Route::get('/database_download', [ExportDbController::class, 'export'])->name('downloadSql');

Route::get('/dashboard', [App\Http\Controllers\AdminController::class, 'dashboard'])->name('dashboard');
Route::get('/notificationCount', [App\Http\Controllers\AdminController::class, 'notificationCount'])->name('notificationCount');
Route::get('/quarterlyReportAdmin/{id}', [App\Http\Controllers\AdminController::class, 'quarterlyReportAdmin'])->name('quarterlyReportAdmin');

// show application (admin | inbox, outbox, ..)
Route::get('/showApplication/{id}', [App\Http\Controllers\AdminController::class, 'showApplication'])->name('showApplication');

Route::get('/new_case_export', [App\Http\Controllers\AdminController::class, 'new_case_excel'])->name('new_case_excel');
Route::get('/approve_export', [App\Http\Controllers\AdminController::class, 'approve_excel'])->name('approve_excel');

Route::get('/reject_export',[App\Http\Controllers\AdminController::class, 'reject_excel'])->name('reject_excel');
Route::get('/relatedAssign', [App\Http\Controllers\AdminController::class, 'relatedAssign'])->name('relatedAssign');

Route::get('/showAdminReport/{key}', [App\Http\Controllers\AdminController::class, 'showAdminReport'])->name('showAdminReport');

// resignSearch route
Route::post('/adminResignSearch', [App\Http\Controllers\AdminController::class, 'adminResignSearch'])->name('adminResignSearch');

Route::get('/resignAttach/{id}/{tbl}', [App\Http\Controllers\AdminController::class, 'resignAttach'])->name('resignAttach');

// educationSearch route
Route::post('/adminEducationSearch', [App\Http\Controllers\AdminController::class, 'adminEducationSearch'])->name('adminEducationSearch');

//companyprofileregistrationSearch route
Route::post('/adminProfileSearch', [App\Http\Controllers\AdminController::class, 'adminProfileSearch'])->name('adminProfileSearch');
Route::get('/adminProfileRegChart', [App\Http\Controllers\AdminController::class, 'adminProfileRegChartFetch'])->name('fetch_company_reg_chart');

Route::get('/export_excel/{key}', [App\Http\Controllers\AdminController::class, 'exportReport'])->name('export-excel');
Route::get('/profile_foreign_labour_export_admin/{profile_id}', [App\Http\Controllers\AdminController::class, 'profile_foreign_labour_excel'])->name('profile_foreign_labour_export_admin');
Route::get('/foreign_labour_filter', [App\Http\Controllers\AdminController::class, 'foreign_labour_filter'])->name('foreign_labour_filter');
Route::get('/exist_foreign_labour_filter', [App\Http\Controllers\AdminController::class, 'exist_foreign_labour_filter'])->name('exist_foreign_labour_filter');
Route::prefix('profiles')->name('profiles.')->group(function () {
    Route::get('/', [AdminController::class, 'profiles'])->name('index');
    Route::get('/{id}', [AdminController::class, 'profile'])->name('show');
});
Route::get('/assignfilter', [AdminController::class, 'assignfilter'])->name('assignfilter');
Route::get('/statusfilter', [AdminController::class, 'statusfilter'])->name('statusfilter');
Route::get('/profilecom_search', [AdminController::class, 'profilecom_search'])->name('profilecom_search');

// AdminProfile
Route::get('/adminProfile', function () {
    return view('admin.adminProfile');
})->name('Admin-Profile');

// Admin application detail
Route::get('/appDetail/labour/{id}/{formId}', [App\Http\Controllers\AdminController::class, 'appDetailLabour'])->name('appDetailLabour');
Route::get('/foreign_labour_export', [App\Http\Controllers\AdminController::class, 'foreignLabourExport'])->name('foreign_labour_export');
Route::get('/existing_foreign_labour_export', [App\Http\Controllers\AdminController::class, 'existing_foreign_labour_export'])->name('existing_foreign_labour_export');
Route::get('/appDetail/labourIncrease/{id}/{formId}', [App\Http\Controllers\AdminController::class, 'appDetailLabourIncrease'])->name('appDetailLabourIncrease');

Route::get('/appDetailLabourAttach/{id}', [App\Http\Controllers\AdminController::class, 'appDetailLabourAttach'])->name('appDetailLabourAttach');
Route::get('/applicantDetail/{id}', [App\Http\Controllers\AdminController::class, 'applicantDetail'])->name('applicantDetail');

Route::post('/requestPaymentAmend/{id}', [App\Http\Controllers\AdminController::class, 'RequestPaymentAmend'])->name('RequestPaymentAmend');

// Admin Item detail
Route::get('/appDetailMachineForm6/{id}/{formId}', [App\Http\Controllers\AdminController::class, 'appDetailMachineForm6'])->name('appDetailMachineForm6');

Route::get('/appDetailMachineInvoice/{id}/{formId}', [App\Http\Controllers\AdminController::class, 'appDetailMachineInvoice'])->name('appDetailMachineInvoice');

Route::get('/appDetailRawForm6/{id}/{formId}', [App\Http\Controllers\AdminController::class, 'appDetailRawForm6'])->name('appDetailRawForm6');
// Route::get('/rawForm6Approve/{id}', [App\Http\Controllers\AdminController::class, 'rawForm6Approve'])->name('rawForm6Approve');

Route::get('/appDetailRawInvoice/{id}/{formId}', [App\Http\Controllers\AdminController::class, 'appDetailRawInvoice'])->name('appDetailRawInvoice');

Route::get('/appDetailAnRawTax/{id}/{formId}', [App\Http\Controllers\AdminController::class, 'appDetailAnRawTax'])->name('appDetailAnRawTax');

Route::get('/appDetailRawTaxInvoice/{id}/{formId}', [App\Http\Controllers\AdminController::class, 'appDetailRawTaxInvoice'])->name('appDetailRawTaxInvoice');

Route::get('/appDetailInitialRawForm6/{id}/{formId}', [App\Http\Controllers\AdminController::class, 'appDetailInitialRawForm6'])->name('appDetailInitialRawForm6');

Route::get('/appDetailDrawbackTI/{id}/{formId}', [App\Http\Controllers\AdminController::class, 'appDetailDrawbackTI'])->name('appDetailDrawbackTI');

Route::get('/appDetailExportDrawbackTI/{id}/{formId}', [App\Http\Controllers\AdminController::class, 'appDetailExportDrawbackTI'])->name('appDetailExportDrawbackTI');
// Export
// Reexport raw
Route::get('/appDetailReExportRaw/{id}/{formId}', [App\Http\Controllers\AdminController::class, 'appDetailReExportRaw'])->name('appDetailReExportRaw');

// Reexport machine
Route::get('/appDetailReExportMachine/{id}/{formId}', [App\Http\Controllers\AdminController::class, 'appDetailReExportMachine'])->name('appDetailReExportMachine');

// Return machine
Route::get('/appDetailReturnMachine/{id}/{formId}', [App\Http\Controllers\AdminController::class, 'appDetailReturnMachine'])->name('appDetailReturnMachine');

// Return raw
Route::get('/appDetailReturnRaw/{id}/{formId}', [App\Http\Controllers\AdminController::class, 'appDetailReturnRaw'])->name('appDetailReturnRaw');

Route::get('/appDetailFinishGood/{id}/{formId}', [App\Http\Controllers\AdminController::class, 'appDetailFinishGood'])->name('appDetailFinishGood');
Route::get('/fishishGoodSendBack/{id}', [App\Http\Controllers\AdminController::class, 'fishishGoodSendBack'])->name('fishishGoodSendBack');

// Machine/ Raw Amend
Route::get('/appDetailMachineAmend/{id}/{formId}', [App\Http\Controllers\AdminController::class, 'appDetailMachineAmend'])->name('appDetailMachineAmend');

Route::get('/appDetailRawAmend/{id}/{formId}', [App\Http\Controllers\AdminController::class, 'appDetailRawAmend'])->name('appDetailRawAmend');

Route::get('/appDetailInvoiceAmend/{id}/{formId}', [App\Http\Controllers\AdminController::class, 'appDetailInvoiceAmend'])->name('appDetailInvoiceAmend');

Route::get('/appDetailRepairAndReturn/{id}/{formId}', [App\Http\Controllers\AdminController::class, 'appDetailRepairAndReturn'])->name('appDetailRepairAndReturn');

Route::post('addLandFormInfo', [App\Http\Controllers\AmendmentController::class, 'addLandFormInfo'])->name('addLandFormInfo');
Route::get('fetchLandFormInfo', [App\Http\Controllers\AmendmentController::class, 'fetchLandFormInfo'])->name('fetchLandFormInfo');
Route::get('viewLandFormInfo', [App\Http\Controllers\AmendmentController::class, 'viewLandFormInfo'])->name('viewLandFormInfo');
Route::delete('/deleteLandFormInfo', [App\Http\Controllers\AmendmentController::class, 'deleteLandFormInfo'])->name('deleteLandFormInfo');

Route::get('/appDetailChangeLocOfInv/{id}/{formId}', [App\Http\Controllers\AdminController::class, 'appDetailChangeLocOfInv'])->name('appDetailChangeLocOfInv');

Route::get('/appDetailCommercialDate/{id}/{formId}', [App\Http\Controllers\AdminController::class, 'appDetailCommercialDate'])->name('appDetailCommercialDate');

Route::get('/appDetailStopEnterprise/{id}/{formId}', [App\Http\Controllers\AdminController::class, 'appDetailStopEnterprise'])->name('appDetailStopEnterprise');

Route::controller(AdminController::class)->group(function () {
    // reinvest profit
    Route::get('/appDetailReinvestProfit/{id}/{formId}', 'appDetailReinvestProfit')->name('appDetailReinvestProfit');

    // loan approval
    Route::get('/appDetailLoanApporval/{id}/{formId}', 'appDetailLoanApproval')->name('appDetailLoanApproval');

    // land lease contract
    Route::get('/appDetailLandLeaseContract/{id}/{formId}', 'appDetailLandLeaseContract')->name('appDetailLandLeaseContract');

    // amend product
    Route::get('/appDetailAmendProduct/{id}/{formId}', 'appDetailAmendProduct')->name('appDetailAmendProduct');

    // change type of business
    Route::get('/appDetailChangeTypeofBusiness/{id}/{formId}', 'appDetailChangeTypeofBusiness')->name('appDetailChangeTypeofBusiness');

    // amend business system
    Route::get('/appDetailChangeBusinessSystem/{id}/{formId}', 'appDetailChangeBusinessSystem')->name('appDetailChangeBusinessSystem');

    // amend contract
    Route::get('/appDetailAmendContract/{id}/{formId}', 'appDetailAmendContract')->name('appDetailAmendContract');

    //invetment plan change
    Route::get('/appDetailInvestmentPlanChange/{id}/{formId}', 'appDetailInvestmentPlanChange')->name('appDetailInvestmentPlanChange');

    //foreign currency transfer
    Route::get('/appDetailForeignCurrencyTransfer/{id}/{formId}', 'appDetailForeignCurrencyTransfer')->name('appDetailForeignCurrencyTransfer');
    Route::get('/budgeInfoShow', 'budgeInfoShow')->name('budgeInfoShow');
    Route::post('/budgeInfoUpdate', 'budgeInfoUpdate')->name('budgeInfoUpdate');

    Route::get('/fundInfoShow', 'fundInfoShow')->name('fundInfoShow');
    Route::post('/fundInfoUpdate', 'fundInfoUpdate')->name('fundInfoUpdate');

    //notesheet print

    // amend note sheet print
    Route::post('/printAmendNotesheet/{id}', 'printAmendNotesheet')->name('printAmendNotesheet');

    Route::post('/assign', 'assignProfile')->name('assignProfile');
    Route::post('/confirm', 'confirmState')->name('confirmState');
    Route::post('/profileRemarkStore', 'profileRemarkStore')->name('profileRemarkStore');
    Route::get('/companyProfileApprove/{profileId}', 'companyProfileApprove')->name('companyProfileApprove');
    Route::post('/companyProfileSendback/{profileId}', 'companyProfileSendback')->name('companyProfileSendback');
    Route::post('/companyProfileReject/{profileId}', 'companyProfileReject')->name('companyProfileReject');
    Route::post('/companyProfileTurnDown/{profileId}', 'companyProfileTurnDown')->name('companyProfileTurnDown');

    Route::get('/fetch_remark', 'fetch_remark')->name('fetch_remark');

    // land admin
    Route::get('/fetchLandAdmin', 'fetchLandAdmin')->name('fetchLandAdmin');

    // Route::get('/reports', )
});

//Route::get('/viewProposalItem/{id}/{itemType}', [App\Http\Controllers\AdminController::class, 'viewProposalItem'])->name('viewProposalItem');

// ajax data
Route::post('toname', [App\Http\Controllers\AdminController::class, 'toName'])->name('toAdminName');

Route::post('/application/send', [App\Http\Controllers\AdminController::class, 'applicationSend'])->name('applicationSend');
Route::post('/application/approve/{id}', [App\Http\Controllers\AdminController::class, 'approve'])->name('approve');
Route::get('/itemApprove/{id}', [App\Http\Controllers\AdminController::class, 'itemApprove'])->name('itemApprove');
Route::get('/approve/get/{id}', [App\Http\Controllers\AdminController::class, 'approveAmend'])->name('approve.investor.amend');
Route::post('/application/reject/{id}', [App\Http\Controllers\AdminController::class, 'reject'])->name('reject');
Route::post('/application/sendback/{id}', [App\Http\Controllers\AdminController::class, 'sendback'])->name('sendback');
Route::post('/application/instructionRequest/{id}', [App\Http\Controllers\AdminController::class, 'instructionRequest'])->name('instructionRequest');
Route::post('/application/instructionReturn/{id}', [App\Http\Controllers\AdminController::class, 'instructionReturn'])->name('instructionReturn');
Route::post('/replyLetter/sendTo/{id}', [App\Http\Controllers\AdminController::class, 'replyLetterSendTo'])->name('replyLetterSendTo');

Route::controller(SuperAdminController::class)->group(function () {
    // Super admin
    Route::get('/rankCaseOfficerRelation', 'rankCaseOfficerRelation')->name('rankCaseOfficerRelation');
    Route::post('/rankCheck', 'rankCheck')->name('rankCheck');
    Route::get('/superAdmin/adminManagement', 'adminManagement')->name('adminManagement');
    Route::get('/superAdmin/adminManagementCreate/{id}', 'adminManagementCreate')->name('adminManagementCreate');
    Route::post('/superAdmin/adminCreateEdit', 'adminCreateEdit')->name('adminCreateEdit');
    Route::get('/superAdmin/adminManagementDelete/{id}', 'adminManagementDelete')->name('adminManagementDelete');
    Route::get('/superAdmin/changePassword', 'changePassword')->name('changePassword');
    Route::post('/superAdmin/changePasswordStore', 'changePasswordStore')->name('changePasswordStore');
    Route::get('/superAdmin/changePasswordAll/{id}', 'changePasswordAll')->name('changePasswordAll');
    Route::post('/superAdmin/changePasswordAllStore/{id}', 'changePasswordAllStore')->name('changePasswordAllStore');

    Route::get('/superAdmin/userManagement', 'userManagement')->name('userManagement');
    Route::get('/superAdmin/changePasswordUser/{id}', 'changePasswordUser')->name('changePasswordUser');
    Route::post('/superAdmin/changePasswordUserStore/{id}', 'changePasswordUserStore')->name('changePasswordUserStore');
    Route::get('/superAdmin/changeEmail/{id}', 'changeEmail')->name('changeEmail');
    Route::post('/superAdmin/changeEamilStore/{id}', 'changeEmailStore')->name('changeEmailStore');




    Route::get('/superAdmin/formManagement', 'formManagement')->name('formManagement');
    Route::get('/superAdmin/formManagementCreate/{id}', 'formManagementCreate')->name('formManagementCreate');
    Route::post('/superAdmin/formCreateEdit', 'formCreateEdit')->name('formCreateEdit');
    Route::get('/superAdmin/formManagementDelete/{id}', 'formManagementDelete')->name('formManagementDelete');

    Route::get('/superAdmin/formRankManagement', 'formRankManagement')->name('formRankManagement');
    Route::get('/superAdmin/formRankManagementCreate/{id}', 'formRankManagementCreate')->name('formRankManagementCreate');
    Route::post('/superAdmin/formRankCreateEdit', 'formRankCreateEdit')->name('formRankCreateEdit');
    Route::get('/superAdmin/formRankManagementDelete/{id}', 'formRankManagementDelete')->name('formRankManagementDelete');

    Route::get('/superAdmin/adminSection', 'adminSection')->name('adminSection');
    Route::get('/superAdmin/adminSectionEdit/{id}', 'adminSectionEdit')->name('adminSectionEdit');
    Route::post('/superAdmin/adminSectionStore', 'adminSectionStore')->name('adminSectionStore');
});

Route::get('/attachDesc', [App\Http\Controllers\AmendmentController::class, 'attachDesc'])->name('attachDesc');
Route::post('/attachDesc/store', [App\Http\Controllers\AmendmentController::class, 'storeAttachDesc'])->name('storeAttachDesc');

//amendment investor side
//investor amendment
Route::get('/amendment/investor', [App\Http\Controllers\AmendmentController::class, 'InvestorAmendForm'])->name('investor.amendment');
Route::post('/amendment/investor/store', [App\Http\Controllers\AmendmentController::class, 'storeInvestorAmend'])->name('investor.amendment.store');

Route::get('/investorAmendShow/{id}', [App\Http\Controllers\AmendmentController::class, 'showInvestorAmend'])->name('investorAmendShow');
Route::get('/investorAmendSendback/{id}', [App\Http\Controllers\AmendmentController::class, 'sendbackInvestorAmend'])->name('investor.amendment.sendback');
Route::get('/investorAmendApprove/{id}', [App\Http\Controllers\AmendmentController::class, 'approveInvestorAmend'])->name('investor.amendment.approve');
Route::post('/AmendUpdate/{id}', [App\Http\Controllers\AmendmentController::class, 'sendbackAmendUpdate'])->name('amendment.update');

//company amendment
Route::get('/amendment/company', [App\Http\Controllers\AmendmentController::class, 'CompanyAmendForm'])->name('company.amendment');
Route::post('/amendment/company/store', [App\Http\Controllers\AmendmentController::class, 'storeCompanyAmend'])->name('company.amendment.store');

Route::get('/companyAmendShow/{id}', [App\Http\Controllers\AmendmentController::class, 'showCompanyAmend'])->name('companyAmendShow');
Route::get('/companyAmendSendback/{id}', [App\Http\Controllers\AmendmentController::class, 'sendbackCompanyAmend'])->name('company.amendment.sendback');
Route::get('/companyAmendApprove/{id}', [App\Http\Controllers\AmendmentController::class, 'approveCompanyAmend'])->name('company.amendment.approve');
Route::get('/paymentSend/{id}', [App\Http\Controllers\AmendmentController::class, 'paymentSend'])->name('amendment.payment');

//parent company amendment
Route::get('/amendment/parent', [App\Http\Controllers\AmendmentController::class, 'ParentAmendForm'])->name('parent.amendment');
Route::post('/amendment/parentCom/store', [App\Http\Controllers\AmendmentController::class, 'storeParentComAmend'])->name('parentCom.amendment.store');
Route::get('/parentAmendShow/{id}', [App\Http\Controllers\AmendmentController::class, 'showParentComAmend'])->name('parentComAmendShow');
Route::get('/parentAmendSendback/{id}', [App\Http\Controllers\AmendmentController::class, 'sendbackParentComAmend'])->name('parentCom.amendment.sendback');
Route::get('/parentAmendApprove/{id}', [App\Http\Controllers\AmendmentController::class, 'approveParentComAmend'])->name('parentCom.amendment.approve');

//form of investment amendment
Route::get('/amendment/formOfInvestment', [App\Http\Controllers\AmendmentController::class, 'formofInvestmentForm'])->name('formOfInvestment.amendment');
Route::post('/amendment/formofInvest/store', [App\Http\Controllers\AmendmentController::class, 'storeFormofInvestmentAmend'])->name('formOfInvest.amendment.store');
Route::get('/formofInvestAmendShow/{id}', [App\Http\Controllers\AmendmentController::class, 'showFormofInvest'])->name('formofInvestShow');
Route::get('/FormofInvestAmendSendback/{id}', [App\Http\Controllers\AmendmentController::class, 'sendbackFormofInvest'])->name('formofInvest.amendment.sendback');
Route::get('/FormofInvestAmendApprove/{id}', [App\Http\Controllers\AmendmentController::class, 'approveFormofInvestAmend'])->name('formofInvest.amendment.approve');

//form of investment amendment
Route::get('/shareTransfer', [App\Http\Controllers\FinanceController::class, 'shareTransfer'])->name('shareTransfer');
Route::post('/shareTransferStore', [App\Http\Controllers\FinanceController::class, 'shareTransferStore'])->name('shareTransferStore');
Route::get('/appDetailShareTransfer/{id}/{formId}', [App\Http\Controllers\AdminController::class, 'appDetailShareTransfer'])->name('appDetailShareTransfer');
Route::get('/shareTransferShow/{id}', [App\Http\Controllers\HomeController::class, 'shareTransferShow'])->name('shareTransferShow');
Route::get('/shareTransferSendback/{id}', [App\Http\Controllers\HomeController::class, 'shareTransferSendback'])->name('shareTransferSendback');
Route::get('/shareTransferApprove/{id}', [App\Http\Controllers\HomeController::class, 'shareTransferApprove'])->name('shareTransferApprove');
Route::post('/financeUpdate/{id}', [App\Http\Controllers\FinanceController::class, 'financeUpdate'])->name('financeUpdate');

//sale ratio amendment
Route::get('/amendment/saleRatio', [App\Http\Controllers\AmendmentController::class, 'saleRatioAmendForm'])->name('saleRatio.amendment');
Route::post('/amendment/saleRatio/store', [App\Http\Controllers\AmendmentController::class, 'storeSaleRatioAmend'])->name('saleRatio.amendment.store');
Route::get('/showSaleRatioAmend/{id}', [App\Http\Controllers\AmendmentController::class, 'showSaleRatioAmend'])->name('showSaleRatioAmend');
Route::get('/saleRatioAmendSendback/{id}', [App\Http\Controllers\AmendmentController::class, 'sendbackSaleRatioAmend'])->name('saleRatio.amendment.sendback');
Route::get('/saleRatioAmendApprove/{id}', [App\Http\Controllers\AmendmentController::class, 'approveSaleRatioAmend'])->name('saleRatio.amendment.approve');

// increase investment period amendment
Route::get('/increaseInvestmentPeriod', [App\Http\Controllers\AmendmentController::class, 'increaseInvestmentPeriod'])->name('investmentPeriod.amendment');
Route::post('/submitIncreaseInvPeriod', [App\Http\Controllers\AmendmentController::class, 'submitIncreaseInvPeriod'])->name('submitIncreaseInvPeriod');

Route::get('/increaseInvPeriodShow/{id}', [App\Http\Controllers\AmendmentController::class, 'increaseInvPeriodShow'])->name('increaseInvPeriodShow');
Route::get('/increaseInvPeriodSendbackShow/{id}', [App\Http\Controllers\AmendmentController::class, 'increaseInvPeriodSendbackShow'])->name('increaseInvPeriodSendbackShow');
Route::get('/increaseInvPeriodRpLetter/{id}', [App\Http\Controllers\AmendmentController::class, 'increaseInvPeriodRpLetter'])->name('increaseInvPeriodRpLetter');

Route::get('/appDetailIncreaseInvPeriod/{id}/{formId}', [App\Http\Controllers\AdminController::class, 'appDetailIncreaseInvPeriod'])->name('appDetailIncreaseInvPeriod');

Route::get('/changeTypeofBusiness', [App\Http\Controllers\AmendmentController::class, 'changeTypeofBusiness'])->name('changeTypeofBusiness');
Route::post('/submitChangeTypeofBusiness', [App\Http\Controllers\AmendmentController::class, 'submitChangeTypeofBusiness'])->name('submitChangeTypeofBusiness');

// amend print
Route::get('printInvestorAmendReply/{id}', [App\Http\Controllers\FormController::class, 'printInvestorAmendReply'])->name('investor.amend.print');
Route::get('printCompanyAmendReply/{id}', [App\Http\Controllers\FormController::class, 'printCompanyAmendReply'])->name('company.amend.print');
Route::get('printParentAmendReply/{id}', [App\Http\Controllers\FormController::class, 'printParentAmendReply'])->name('parent.amend.print');
Route::get('printFormofInvestAmendReply/{id}', [App\Http\Controllers\FormController::class, 'printFormofInvestAmendReply'])->name('formffInvest.amend.print');
Route::get('printSaleRatioAmendReply/{id}', [App\Http\Controllers\FormController::class, 'printSaleRatioAmendReply'])->name('saleRatio.amend.print');

//share transfer
Route::get('printShareTransfer/{id}', [App\Http\Controllers\FormController::class, 'printShareTransfer'])->name('printShareTransfer');

//admin  side amendment
//permit profile amend
Route::get('/investorAmendment/{id}/{formId}', [App\Http\Controllers\AdminController::class, 'investorAmend'])->name('admin.investor.amend');
Route::get('/companyAmendment/{id}/{formId}', [App\Http\Controllers\AdminController::class, 'companyAmend'])->name('admin.company.amend');
Route::get('/parentComAmendment/{id}/{formId}', [App\Http\Controllers\AdminController::class, 'parentComAmend'])->name('admin.parentCom.amend');
Route::get('/formofInvestAmendment/{id}/{formId}', [App\Http\Controllers\AdminController::class, 'formofInvestAmend'])->name('admin.formofInvest.amend');
Route::get('/saleRatioAmendment/{id}/{formId}', [App\Http\Controllers\AdminController::class, 'saleRatioAmend'])->name('admin.saleRatio.amend');

Route::get('/constructionPeriodExtend/{id}/{formId}', [App\Http\Controllers\AdminController::class, 'constructionPeriodExtend'])->name('constructionPeriodExtend');
Route::post('/constructionPeriodStore', [App\Http\Controllers\AdminController::class, 'constructionPeriodStore'])->name('constructionPeriodStore');
Route::get('/constructionPeriodDelete/{id}/{headId}', [App\Http\Controllers\AdminController::class, 'constructionPeriodDelete'])->name('constructionPeriodDelete');

Route::controller(ReportingController::class)->group(function () {
    //quarterly report
    Route::get('/quarterlyReportList', 'quarterlyReportList')->name('quarterlyReportList');

    Route::get('/quarterlyReport', 'quarterlyReport')->name('quarterlyReport');

    Route::post('quarterlyReportShare', 'quarterlyReportShare')->name('quarterlyReportShare');
    Route::get('/get-quarterlyReportShare', 'fetchQuarterlyReportShare')->name('fetchQuarterlyReportShare');
    Route::delete('/delete-quarterlyReportShare', 'deleteQuarterlyReportShare')->name('deleteQuarterlyReportShare');
    Route::get('/getIndividualShareHolder', 'getIndividualShareHolder')->name('getIndividualShareHolder');
    Route::post('/updateIndividualShareHolder', 'updateIndividualShareHolder')->name('updateIndividualShareHolder');

    Route::get('/get-getindiproduct/{product}', 'getindiproduct')->name('getindiproduct');
    Route::post('quarterlyReportPrduct', 'quarterlyReportPrduct')->name('quarterlyReportPrduct');
    Route::get('/get-quarterlyReportPrduct', 'fetchQuarterlyReportProduct')->name('fetchQuarterlyReportProduct');
    Route::delete('/delete-quarterlyReportPrduct', 'deleteQuarterlyReportProduct')->name('deleteQuarterlyReportProduct');

    Route::get('/get-getindiInsurance/{ins}', 'getindiInsurance')->name('getindiInsurance');
    Route::post('quarterlyReportInsurance', 'quarterlyReportInsurance')->name('quarterlyReportInsurance');
    Route::get('/get-quarterlyReportInsurance', 'fetchQuarterlyReportInsurance')->name('fetchQuarterlyReportInsurance');
    Route::delete('/delete-quarterlyReportInsurance', 'deleteQuarterlyReportInsurance')->name('deleteQuarterlyReportInsurance');

    Route::get('/get-getindilocalemp/{localemplo}', 'getindilocalemp')->name('getindilocalemp');
    Route::post('quarterlyReportLocalEmp', 'quarterlyReportLocalEmp')->name('quarterlyReportLocalEmp');
    Route::get('/get-quarterlyReportLocalEmp', 'fetchQuarterlyReportLocalEmp')->name('fetchQuarterlyReportLocalEmp');
    Route::delete('/delete-quarterlyReportLocalEmp', 'deleteQuarterlyReportLocalEmp')->name('deleteQuarterlyReportLocalEmp');

    Route::post('storeQuarterlyReport', 'storeQuarterlyReport')->name('storeQuarterlyReport');
    Route::get('showQuarterlyReport/{id}', 'showQuarterlyReport')->name('showQuarterlyReport');

    //annual report
    Route::get('/annualReportList', 'annualReportList')->name('annualReportList');
    Route::get('/createAnnualReport', 'createAnnualReport')->name('createAnnualReport');
    Route::post('submitAnnualReport', 'submitAnnualReport')->name('submitAnnualReport');
});

Route::controller(RawController::class)->group(function () {
    Route::get('/fetchRawHistory', 'fetchRawHistory')->name('fetchRawHistory');
    Route::post('/addRawHistory', 'addRawHistory')->name('addRawHistory');
    Route::delete('/deleteRawHistory', 'deleteRawHistory')->name('deleteRawHistory');
});

/**
 * UI Url (Only for development, delete after backend complete)
 */
Route::get('/admin/inbox', function () {
    return view('admin.inbox');
});

Route::post('/fetchPhaseIData', [App\Http\Controllers\AdminController::class, 'fetchPhaseIData'])->name('fetchPhaseIData');
Route::get('/myinoAPI', [App\Http\Controllers\AdminController::class, 'myinoAPI'])->name('myinoAPI');

Route::get('/newreplyletter', function () {
    return view('newreplyletter');
});

Route::get('/replyLetterIncrease', function () {
    return view('replyLetterIncrease');
});

// Reply Letters
Route::get('/replyProposalAmend', function () {
    return view('admin.replyLetter.replyProposalAmend');
});

Route::get('/replyLabourTemplate', function () {
    return view('admin.replyLetter.replyLabourTemplate');
});

Route::get('/replyPermitAmend', function () {
    return view('admin.replyLetter.replyPermitAmend');
});

Route::get('/replyLaboutPrint', function () {
    return view('admin.Print.replyLaboutPrint');
});

//Quarterly Performance Report
Route::get('/QuarterlyPerformanceReport', function () {
    return view('QuarterlyPerformanceReport');
});

// Machienry
Route::get('/machineryIncreasement', function () {
    return view('Machinery.machineryIncreasement');
})->name('machineryIncreasement.home');

Route::get('/machineryIncreasementAdd', function () {
    return view('Machinery.machineryIncreasementAdd');
})->name('machineryIncreasement.Add');

Route::get('/machinery', function () {
    return view('Machinery.machinery');
});

Route::get('/machineryImport', function () {
    return view('Machinery.machineryImport');
})->name('machinery.import');

Route::get('/machineProposalDesign', function () {
    return view('Machinery.machineryProposal');
});

// Form15
Route::get('/form15', function () {
    return view('form15');
});

Route::get('/payment', function () {
    return view('payment/payment');
})->name('payment');

// Blacklist Checker Routes
Route::get('/check_labour_case', [AdminController::class, 'checkLabourCase'])->name('checkLabourCase');
Route::get('/labour_case/{id}', [AdminController::class, 'showLabourCase'])->name('showLabourCase');

Route::get('/send_to_check/{id}', [AdminController::class, 'sendToCheck'])->name('sendToCheck');

Route::get('/blacklist/{id}/approve', [AdminController::class, 'blacklistApprove'])->name('blacklist.approve');
Route::post('/blacklsit/{id}/reject', [AdminController::class, 'blacklistReject'])->name('blacklist.reject');

// Region, District Dependent Dropdown
Route::get('/getDistrict', [ProfileController::class, 'getDistrict'])->name('getDistrict');
Route::get('/getTownship', [ProfileController::class, 'getTownship'])->name('getTownship');
Route::get('/getSubtownship', [ProfileController::class, 'getSubtownship'])->name('getSubtownship');
// Route::get('/file/{path}', function($path){
//     return response()->file(storage_path('app/upload').$path);
// })->middleware(['auth:admin','auth'])->name('file')->where('path', '.*');

Route::get('/file/{path}', function($path){
    $isAdmin = auth()->guard('admin')->check();
    $isUser = auth()->check();

    if ($isAdmin || $isUser) {
        if(File::exists(storage_path('app/upload').$path)){
            return response()->file(storage_path('app/upload').$path);
        } else {
            abort(404, 'File Not Found');
        }
    } else {
        abort(403, 'Unauthorized');
    }
})->name('file')->where('path', '.*');

Route::post('/approve_user', [AdminController::class, 'approve_user'])->name('approve_user');
Route::post('/reject_user', [AdminController::class, 'reject_user'])->name('reject_user');
Route::get('/user_status/{status}', [AdminController::class, 'user_status'])->name('user_status');
Route::post('/userStatusSearch', [AdminController::class, 'userStatusSearch'])->name('userStatusSearch');

Route::get('/filingHistoryProfile', [App\Http\Controllers\AdminController::class, 'filingHistory'])->name('filingHistoryProfile');
Route::post('/filingHistorySearch', [AdminController::class, 'filingHistorySearch'])->name('filingHistorySearch');
Route::get('/filing_history_export', [AdminController::class, 'filing_history_export'])->name('filing_history_export');
// Route::get('/deleteProfileAtt/{id}', [ProfileController::class, 'deleteProfileAtt'])->name('deleteProfileAtt');
env('DEV') && Route::prefix('dev')->group(fn () => require __DIR__.'/dev.php');
