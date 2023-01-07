<?php

namespace App\Http\Controllers;

class EmployeeController extends Controller
{
    /**
     * Return view of employee page
     */
    public function index()
    {
        return view('labour.employeeForm');
    }
}
