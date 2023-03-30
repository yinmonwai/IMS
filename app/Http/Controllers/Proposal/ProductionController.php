<?php

namespace App\Http\Controllers\Proposal;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ProductionController extends Controller
{
    public function index()
    {
        return view('proposal.production-tab');
    }

    public function store() {}
}
