<?php

namespace App\Http\Controllers\Proposal;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class RawController extends Controller
{
    public function index()
    {
        return view('proposal.raw-tab');
    }

    public function store() {}
}
