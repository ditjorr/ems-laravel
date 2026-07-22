<?php

namespace App\Http\Controllers;

use App\Models\Employee;

class HomeController extends Controller
{
    public function index()
    {
        $totalEmployee = Employee::count();

        $totalDepartment = Employee::distinct('department')->count('department');

        $totalMale = Employee::where('gender', 'L')->count();

        $totalFemale = Employee::where('gender', 'P')->count();

        $latestEmployees = Employee::latest()->take(5)->get();

        return view('home', compact(
            'totalEmployee',
            'totalDepartment',
            'totalMale',
            'totalFemale',
            'latestEmployees'
        ));
    }
}
