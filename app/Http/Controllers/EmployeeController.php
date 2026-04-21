<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use app\Models\Employee;

class EmployeeController extends Controller
{
    public function index()
    {
        $employes = Employee::all();
        return view('employees.index', compact('employes'));
    }

    public function show($id)
    {
        $employe = Employee::findOrFail($id);
        return view('employees.show', compact('employe'));
    }
}
