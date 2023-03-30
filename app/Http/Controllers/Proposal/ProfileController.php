<?php

namespace App\Http\Controllers\Proposal;

use App\Http\Controllers\Controller;

class ProfileController extends Controller
{
    public function index()
    {
        return view('proposal.profile');
    }

    public function store() {}
}
