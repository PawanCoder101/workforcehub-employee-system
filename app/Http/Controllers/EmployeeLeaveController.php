<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\EmployeeLeave;
use Illuminate\Http\Request;

class EmployeeLeaveController extends Controller
{
    public function index(Request $request)
    {
        $query = EmployeeLeave::with('employee');

        // Simple Search
        if ($request->search) {
            $query->whereHas('employee', function($q) use ($request){
                $q->where('name', 'like', "%{$request->search}%");
            });
        }

        // Filter by status
        if ($request->status) {
            $query->where('status', $request->status);
        }

           $leaves = $query->orderBy('id', 'DESC')->paginate(5);

    

        return view('leaves.index', compact('leaves'));
    }

    public function create()
    {
        $employees = Employee::all();
        return view('leaves.create', compact('employees'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'employee_id' => 'required',
            'start_date' => 'required',
            'end_date' => 'required',
            'leave_type' => 'required',
        ]);

        EmployeeLeave::create($request->all());

        return redirect()->route('leaves.index')->with('success', 'Leave Added!');
    }

    public function edit($id)
    {
        $leave = EmployeeLeave::findOrFail($id);
        $employees = Employee::all();

        return view('leaves.edit', compact('leave', 'employees'));
    }

    public function update(Request $request, $id)
    {
        $leave = EmployeeLeave::findOrFail($id);

        $request->validate([
            'employee_id' => 'required',
            'start_date' => 'required',
            'end_date' => 'required',
            'leave_type' => 'required',
        ]);

        $leave->update($request->all());

        return redirect()->route('leaves.index')->with('success', 'Leave Updated!');
    }

    public function destroy($id)
    {
        EmployeeLeave::findOrFail($id)->delete();
        return redirect()->route('leaves.index')->with('success','Leave Deleted!');
    }


    public function approve($id)
{
    $leave = EmployeeLeave::findOrFail($id);
    $leave->status = 'Approved';
    $leave->save();

    return redirect()->back()->with('success', 'Leave Approved Successfully!');
}

public function reject($id)
{
    $leave = EmployeeLeave::findOrFail($id);
    $leave->status = 'Rejected';
    $leave->save();

    return redirect()->back()->with('success', 'Leave Rejected Successfully!');
}



}
