<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Employee;
use App\Models\Department;
use Illuminate\Support\Facades\DB;


class DashboardController extends Controller
{
    public function index()
    {
        // Total employees
        $totalEmployees = Employee::count();

        // Total departments
        $totalDepartments = Department::count();

        // Employees grouped by gender
        $genderData = Employee::select('gender', DB::raw('count(*) as total'))
                        ->groupBy('gender')
                        ->get();

        // Employees grouped by department
        $departmentData = Employee::select('department_id', DB::raw('count(*) as total'))
                            ->groupBy('department_id')
                            ->get();

        return view('dashboard.index', compact(
            'totalEmployees',
            'totalDepartments',
            'genderData',
            'departmentData'
        ));
    }
}
