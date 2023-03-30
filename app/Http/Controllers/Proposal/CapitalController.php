<?php

namespace App\Http\Controllers\Proposal;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class CapitalController extends Controller
{
    public function index()
    {
        return view('proposal.capital-tab');
    }

    public function store() {}
}
