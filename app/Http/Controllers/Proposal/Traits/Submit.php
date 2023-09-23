<?php

namespace App\Http\Controllers\Proposal\Traits;

use Carbon\Carbon;
use Illuminate\Http\Request;
use RealRashid\SweetAlert\Facades\Alert;

trait Submit
{
    use ProfileValidator, HandleUploads;

    public function store(Request $request)
    {
        $this->handleUploads();
        $this->save($request);

        if (request('apply')) {
            $this->profileValidator()->validate();
            profile()->assign_id != null ? profile()->update(['status' => 7]) : profile()->update(['status' => 1 , 'apply_date' =>now()]);
            Alert::success('Your profile/ve been submitted');
        } else {
            Alert::success('Your profile/ve been updated');
        }

        return back()->withInput(['apply']);
    }
}
