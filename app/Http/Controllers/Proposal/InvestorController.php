<?php

namespace App\Http\Controllers\Proposal;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class InvestorController extends Controller
{
    public function index()
    {
        return view('proposal.profile-tab');
    }

    public function store() {}
}
