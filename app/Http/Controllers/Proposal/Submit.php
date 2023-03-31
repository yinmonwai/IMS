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

        $this->profileValidator()->validate();

        request('apply') && profile()->update(['status' => 1]);

        Alert::success(request('apply') ? 'Your profile/ve been submitted' : 'Your profile/ve been updated');

        return back()->withInput(['apply']);
    }
}
