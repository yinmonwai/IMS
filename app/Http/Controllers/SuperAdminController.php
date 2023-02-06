<?php

namespace App\Http\Controllers;

use App\Models\Admin;
use App\Models\ApplicationType;
use App\Models\ApproveLetterNo;
use App\Models\Category;
use App\Models\PermitEndorsementType;
use App\Models\Rank;
use App\Models\Section;
use App\Rules\MatchOldPassword;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class SuperAdminController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:admin');
        // $this->middleware(['auth:admin','superadmin']);
    }

    public function rankCaseOfficerRelation($value = '')
    {
        $ranks = Rank::all();

        return view('superAdmin.rank_caseOfficer_relation', compact('ranks'));
    }

    public function rankCheck(Request $request)
    {
        $caseAssign = $request->caseAssign;
        $caseOfficer = $request->caseOfficer;

        // checked 1
        if (! is_null($caseAssign)) {
            foreach ($caseAssign as $value) {
                $rank = Rank::find($value);
                $rank->update(['IsCaseAssignmentOfficer' => 1]);
            }

            // unchecked 0
            DB::table('ranks')
                  ->whereNotIn('id', $caseAssign)
                  ->update(['IsCaseAssignmentOfficer' => 0]);
        } else {
            DB::table('ranks')
                  ->update(['IsCaseAssignmentOfficer' => 0]);
        }

        if (! is_null($caseOfficer)) {
            foreach ($caseOfficer as $value) {
                $rank = Rank::find($value);
                $rank->update(['IsCaseOfficer' => 1]);
            }

            DB::table('ranks')
                  ->whereNotIn('id', $caseOfficer)
                  ->update(['IsCaseOfficer' => 0]);
        } else {
            DB::table('ranks')
                  ->update(['IsCaseOfficer' => 0]);
        }

        return redirect()->back();
    }

    public function adminManagement()
    {
        $admins = Admin::where('status', '!=', 0)->get();

        return view('superAdmin.adminManagement.index', compact('admins'));
    }

    public function adminManagementCreate($id)
    {
        $ranks = Rank::all();
        $sections = Section::all();
        $permit_types = PermitEndorsementType::all();
        $admin = Admin::find($id);

        return view('superAdmin.adminManagement.createEditAdmin', compact('ranks', 'sections', 'id', 'admin', 'permit_types'));
    }

    public function adminCreateEdit(Request $request)
    {
        $id = $request->admin_id;
        $admin = Admin::find($id);

        if ($id == 0) {
            $request->validate([
                'userID' => ['required', Rule::unique('admins')->where('admins.status', '1')],
                'name' => ['required'],
                'password' => ['required'],
                'confirmPassword' => ['same:password'],
                'rank_id' => ['required'],
                'permitType_id' => ['required'],
            ]);

            Admin::create([
                'UserID' => $request['userID'],
                'UserName' => $request['name'],
                'password' => Hash::make($request['password']),
                'rank_id' => $request['rank_id'],
                'permitType_id' => $request['permitType_id'],
                'status' => 1,
            ]);
        } else {
            $admin->update([
                'UserID' => $request->userID,
                'UserName' => $request->name,
                'rank_id' => $request->rank_id,
                'permitType_id' => $request->permitType_id,
            ]);
        }

        return redirect()->route('adminManagement');
    }

    public function adminManagementDelete($id)
    {
        $admin = Admin::find($id);

        $admin->update(['status' => 0]);

        return redirect()->back();
    }

    public function changePassword($value = '')
    {
        return view('superAdmin.changePassword');
    }

    public function changePasswordStore(Request $request)
    {
        $request->validate([
            'current_password' => ['required', new MatchOldPassword],
            'new_password' => ['required'],
            'new_confirm_password' => ['same:new_password'],
        ]);

        Admin::find(auth()->user()->id)->update(['password' => Hash::make($request->new_password)]);

        return redirect()->back()->with('alert', 'Password Successfully Changed.');
    }

    public function formManagement()
    {
        $applicationType = ApplicationType::where('formNo', '<>', null)->orderBy('category_id', 'asc')->get();

        return view('superAdmin.formManagement.index', compact('applicationType'));
    }

    public function formManagementCreate($id)
    {
        $categories = Category::all();
        $sections = Section::all();
        $approveLetters = ApproveLetterNo::all();
        $applicationType = ApplicationType::find($id);

        return view('superAdmin.formManagement.createEditForm', compact('approveLetters', 'sections', 'id', 'applicationType', 'categories'));
    }

    public function formCreateEdit(Request $request)
    {
        $id = $request->form_id;
        $form = ApplicationType::find($id);
        // dd($request->all(), $id);

        if ($id == 0) {
            $request->validate([
                'name' => ['required'],
                'nameMM' => ['required'],
                'category_id' => ['required'],
                'approveLetter_id' => ['required'],
                'section_id' => ['required'],
                'isMIC' => ['required'],
                'isStateRegion' => ['required'],
            ]);

            ApplicationType::create([
                'name' => $request->name,
                'nameMM' => $request->nameMM,
                'category_id' => $request->category_id,
                'approveLetter_id' => $request->approveLetter_id,
                'section_id' => $request->section_id,
                'Fee' => $request->Fee,
                'mmFee' => $request->mmFee,
                'lateFee' => $request->lateFee,
                'mmlateFee' => $request->mmlateFee,
                'isMIC' => $request->isMIC,
                'isStateRegion' => $request->isStateRegion,
            ]);
        } else {
            $form->update([
                'name' => $request->name,
                'nameMM' => $request->nameMM,
                'category_id' => $request->category_id,
                'approveLetter_id' => $request->approveLetter_id,
                'section_id' => $request->section_id,
                'Fee' => $request->Fee,
                'mmFee' => $request->mmFee,
                'lateFee' => $request->lateFee,
                'mmlateFee' => $request->mmlateFee,
                'isMIC' => $request->isMIC,
                'isStateRegion' => $request->isStateRegion,
            ]);
        }

        return redirect()->route('formManagement')->with('success', 'Action Successfully Done!');
    }

    public function formManagementDelete($id)
    {
        $form = ApplicationType::find($id);

        $form->delete();

        return redirect()->back();
    }

    public function adminSection()
    {
        $admins = Admin::where('rank_id', '!=', 1)->get();

        return view('superAdmin.adminSectionManagement.index', compact('admins'));
    }

    public function adminSectionEdit($id)
    {
        $admin = Admin::findOrFail($id);
        $sections = Section::all();

        return view('superAdmin.adminSectionManagement.adminSectionCreate', compact('admin', 'sections'));
    }

    public function adminSectionStore(Request $request)
    {
        $admin = Admin::findOrFail($request->admin_id);
        $admin->sections()->detach();

        $section_id = $request->section_id;
        if (! is_null($section_id)) {
            for ($i = 0; $i < count($section_id); $i++) {
                $admin->sections()->attach([$section_id[$i]]);
            }
        }

        return redirect()->route('adminSection');
    }
}
