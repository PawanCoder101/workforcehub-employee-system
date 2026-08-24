<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Department;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;



class EmployeeController extends Controller
{



    
public function index(Request $request)
{
    $search = $request->input('search');

    $employees = Employee::with('department')
        ->when($search, function($query, $search) {
            $query->where('name', 'like', "%{$search}%");
        })
        ->latest()
        ->paginate(5);

    $employees->appends(['search' => $search]);

    return view('employees.index', compact('employees', 'search'));
}






public function create()
{
    $departments = Department::all();  
    return view('employees.create', compact('departments'));
}





public function store(Request $request)
{
    $data = $request->validate([
        'name' => 'required',
        'email' => 'required|email|unique:employees,email',
        'phone' => 'nullable',
        'department_id' => 'required|exists:departments,id', 
        'photo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
    ]);

    if($request->hasFile('photo')){
        $data['photo'] = $request->file('photo')->store('employees', 'public');
    }

    Employee::create($data);

    return redirect()->route('employees.index')->with('success','Employee added successfully!');
}



    

    
    public function show(Employee $employee)
    {
        return view('employees.show', compact('employee'));
    }








    public function edit($id)
{
    $employee = Employee::find($id);
    $departments = Department::all();

    return view('employees.edit', compact('employee', 'departments'));
}

  





  public function update(Request $request, Employee $employee)
{
    $data = $request->validate([
        'name' => 'required',
        'email' => 'required|email|unique:employees,email,' . $employee->id,
        'phone' => 'nullable',
        'department_id' => 'required|exists:departments,id', 
        'photo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
    ]);

    if($request->hasFile('photo')){
        if($employee->photo){
            Storage::disk('public')->delete($employee->photo);
        }
        $data['photo'] = $request->file('photo')->store('employees', 'public');
    }

    $employee->update($data);
    return redirect()->route('employees.index')->with('success','Employee updated successfully!');
}







    public function destroy(Employee $employee)
    {
        if($employee->photo){
            Storage::disk('public')->delete($employee->photo);
        }
        $employee->delete();
        return redirect()->route('employees.index')->with('success','Employee deleted successfully!'); 
    }



}
