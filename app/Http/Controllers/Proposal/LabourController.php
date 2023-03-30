<?php

namespace App\Http\Controllers\Proposal;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class LabourController extends Controller
{
    public function index()
    {
        return view('proposal.labour-tab');
    }

    public function store() {}
}
