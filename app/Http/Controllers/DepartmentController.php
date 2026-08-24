<?php

namespace App\Http\Controllers;
use App\Models\Department;
use Illuminate\Http\Request;

class DepartmentController extends Controller
{



    public function index()
    {
        $departments = Department::all();
        return view('departments.index', compact('departments'));
    }




    public function create()
    {
        return view('departments.create');
    }





    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required'
        ]);




        Department::create([
            'name' => $request->name
        ]);

        return redirect()->route('departments.index')->with('success','Department Added');
    }


    

    public function edit($id)

    {
        $department = Department::findOrFail($id);
        return view('departments.edit', compact('department'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required'
        ]);

        $department = Department::findOrFail($id);

        $department->update([
            'name' => $request->name
        ]);

        return redirect()->route('departments.index')->with('success','Department Updated');
    }

    public function destroy($id)
    {
        Department::findOrFail($id)->delete();
        return back()->with('success','Department Deleted');
    }
}
