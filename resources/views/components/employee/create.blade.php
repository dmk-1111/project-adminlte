@extends('adminlte::page')

{{--  @section('title', 'Dashboard')  --}}

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <h1>Create</h1>
        <div>
            <a href="/employees" class="btn btn-secondary">BACK</a>
        </div>
    </div>
@stop

@section('content')
    <div class="row">
        <div class="col-md-12">
            <form action="{{ route('emp-create') }}" method="POST" class="bg-white p-3 rounded shadow" style="border-top: 3px solid #28a745;">
                @csrf
                <div class="form-group d-flex gap-2">
                    <div class="w-100 px-2">
                        <input type="text" name="emp_name" id="emp_name" class="form-control" placeholder="Enter Name" required>
                    </div>
                    <div class="w-100 px-2">
                        <select name="gender" id="gender" class="form-control">
                            <option value="male">Male</option>
                            <option value="female">Female</option>
                        </select>
                    </div>
                </div>
                <div class="form-group d-flex">
                    <div class="w-100 px-2">
                        <input type="date" name="emp_date" id="emp_date" placeholder="YYYY-MM-DD" class="form-control" required>
                    </div>
                    <div class="w-100 px-2">
                        <input type="text" name="emp_phone" id="emp_phone" class="form-control" placeholder="Enter Phone" required>
                    </div>
                </div>
                <div class="form-group">
                    <div class="w-100 px-2">
                        <textarea name="emp_address" id="emp_address" class="form-control" cols="30" rows="3"></textarea>
                    </div>
                </div>
                <div class="form-group m-0 px-2 d-flex justify-content-end">
                    <button type="submit" class="btn btn-success">SUBMIT</button>
                </div>
            </form>
        </div>
    </div>
@stop
