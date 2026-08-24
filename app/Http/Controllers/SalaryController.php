<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Salary;
use Illuminate\Http\Request;

class SalaryController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->search;
        $month = $request->month;
        $year = $request->year;

        $salaries = Salary::with('employee')
            ->when($search, function ($q) use ($search) {
                $q->whereHas('employee', function ($qq) use ($search) {
                    $qq->where('name', 'like', '%' . $search . '%');
                });
            })
            ->when($month, function ($q) use ($month) {
                $q->where('month', $month);
            })
            ->when($year, function ($q) use ($year) {
                $q->where('year', $year);
            })
            ->latest()
            ->paginate(5);

        return view('salaries.index', compact('salaries'));
    }


    public function create()
    {
        $employees = Employee::all();
        return view('salaries.create', compact('employees'));
    }


    public function store(Request $request)
    {
        $request->validate([
            'employee_id' => 'required',
            'month' => 'required',
            'year' => 'required',
            'amount' => 'required'
        ]);

        Salary::create($request->all());

        return redirect()->route('salaries.index')->with('success', 'Salary added successfully');
    }


    public function edit($id)
    {
        $salary = Salary::findOrFail($id);
        $employees = Employee::all();
        return view('salaries.edit', compact('salary', 'employees'));
    }

public function update(Request $request, $id)
{
    $salary = Salary::findOrFail($id);

    $request->validate([
        'employee_id' => 'required',
        'month' => 'required',
        'year' => 'required',
        'amount' => 'required',
        'status' => 'required',
    ]);

    $salary->update($request->all());

    return redirect()->route('salaries.index')
        ->with('success', 'Salary updated successfully!');
}



    public function destroy($id)
    {
        Salary::findOrFail($id)->delete();
        return redirect()->route('salaries.index')->with('success', 'Salary deleted');
    }


}
