<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class EmployeeController extends Controller
{
    /**
     * Return view of employee page
     */
    public function index()
    {
        return view("labour.employeeForm");
    }
}
