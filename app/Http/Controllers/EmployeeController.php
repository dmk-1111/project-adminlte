<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class EmployeeController extends Controller
{
    public function tableEmp(){
        $employees = Employee::orderBy('id', 'DESC')->get()->toArray();
        return view('components.employee.table-emp',['employees' => $employees]);
    }

    public function createEmp(Request $request){
        $validator = Validator::make($request->all(), [
            'emp_name'  => 'required|string|min:3|max:255',
            'gender' => 'required',
            'emp_date' => 'required',
            'emp_phone' => 'required|string|min:9',
            'emp_address' => 'required|string',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        Employee::create([
            'name' => $request->emp_name,
            'gender' => $request->gender,
            'dob' => $request->emp_date,
            'address' => $request->emp_address,
            'phone' => $request->emp_phone
        ]);
        return redirect('/employees')->with('success','Successful created!');
    }
}
