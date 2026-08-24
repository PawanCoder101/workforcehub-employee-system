<?php

namespace App\Http\Controllers;
use App\Models\Attendance;
use App\Models\Employee;
use Illuminate\Http\Request;


class AttendanceController extends Controller
{
    
    
    public function index(Request $request)
    {
        $date = $request->date;

        $attendances = Attendance::with('employee')
            ->when($date, function ($q) use ($date) {
                return $q->whereDate('date', $date);
            })
            ->orderBy('date', 'desc')
            ->paginate(5);

        return view('attendance.index', compact('attendances', 'date'));
    }




    public function create()
    {
        $employees = Employee::all();
        return view('attendance.create', compact('employees'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'employee_id' => 'required',
            'date' => 'required|date',
            'status' => 'required'
        ]);

        Attendance::create($request->all());

        return redirect()->route('attendance.index')->with('success', 'Attendance added successfully');
    }


}

