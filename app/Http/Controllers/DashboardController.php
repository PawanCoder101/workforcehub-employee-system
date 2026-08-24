<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\EmployeeLeave;
use App\Models\Salary;
use App\Models\Attendance;
use App\Models\Department;

class DashboardController extends Controller
{
    public function index()
    {
        $totalEmployees = Employee::count();
        $totalLeaves = EmployeeLeave::count();
        $pendingLeaves = EmployeeLeave::where('status', 'Pending')->count();
        $approvedLeaves = EmployeeLeave::where('status', 'Approved')->count();
        $rejectedLeaves = EmployeeLeave::where('status', 'Rejected')->count();
        $recentLeaves = EmployeeLeave::with('employee')->latest()->take(5)->get();

          $totalSalary      = Salary::sum('amount');
          $recentSalaries = Salary::with('employee')
    ->orderBy('id', 'DESC')
    ->take(5)
    ->get();


          $today = date('Y-m-d');

$todayPresent = Attendance::where('date', $today)->where('status', 'Present')->count();
$todayAbsent = Attendance::where('date', $today)->where('status', 'Absent')->count();
$todayLeave = Attendance::where('date', $today)->where('status', 'Leave')->count();
$todayHalfDay = Attendance::where('date', $today)->where('status', 'Half-Day')->count();

$todayAttendance = Attendance::with('employee')
    ->where('date', $today)
    ->orderBy('employee_id')
    ->get();

     
        // ⭐ Department Add Yahi hai
        $totalDepartments = Department::count();
        $latestDepartments = Department::latest()->take(5)->get();   


     return view('dashboard', compact(
    'totalEmployees',
    'totalLeaves',
    'pendingLeaves',
    'approvedLeaves',
    'rejectedLeaves',
    'recentLeaves',
    'totalSalary',    
    'todayPresent',     
    'todayAbsent',
    'todayLeave',
    'todayHalfDay',
    'todayAttendance',
    'recentSalaries', 
    'totalDepartments',
     'latestDepartments'

        ));
    }
}
