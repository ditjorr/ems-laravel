<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Department;

class HomeController extends Controller
{
    public function index()
    {
        $totalEmployee = Employee::count();

        $totalDepartment = Department::count();

        $totalMale = Employee::where('gender', 'L')->count();

        $totalFemale = Employee::where('gender', 'P')->count();

        $latestEmployees = Employee::with('department')
            ->latest()
            ->take(5)
            ->get();

        return view('home', compact(
            'totalEmployee',
            'totalDepartment',
            'totalMale',
            'totalFemale',
            'latestEmployees'
        ));
    }
}
