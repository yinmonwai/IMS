<?php

namespace App\Http\Controllers\Proposal;

use Illuminate\Http\Request;
use RealRashid\SweetAlert\Facades\Alert;

trait Submit
{
    use ProfileValidator, SaveUploads;

    public function store(Request $request)
    {
        $this->saveUploads();
        $this->save($request);

        if (request('apply')) {
            $this->profileValidator()->validate();
            profile()->update(['status' => 1]);
            Alert::success('Your profile/ve been submitted');
        } else {
            Alert::success('Your profile/ve been updated');
        }

        return back()->withInput(['apply']);
    }
}
