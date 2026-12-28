<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Department;
use Illuminate\Validation\Rule;

class DepartmentController extends Controller
{
    //
    public function index()
    {
        return view('departments.index', ['departments' => Department::orderBy('name')->get()]);
    }

    public function store(Request $request)
    {
        Department::create($request->validate(['name' => 'required|max:100|unique:departments']));
        return back()->with('status', 'Department added');
    }

    public function update(Request $request, Department $department)
    {
        $department->update($request->validate(['name' => ['required', 'max:100', Rule::unique('departments')->ignore($department->id)]]));
        return back()->with('status', 'Department updated');
    }
}
