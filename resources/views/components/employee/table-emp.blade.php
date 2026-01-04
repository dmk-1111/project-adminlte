@extends('adminlte::page')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <h1>Employee</h1>
        <div>
            <a href="/employee/create" class="btn btn-success">NEW +</a>
        </div>
    </div>
@stop

@section('content')
   <div class="box">
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>NAME</th>
                    <th>GENDER</th>
                    <th>DOB</th>
                    <th>ADDRESS</th>
                    <th>PHONE</th>
                    <th>ACTION</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($employees ?? [] as $emp)
                    <tr>
                        <td>{{ $emp['name'] }}</td>
                        <td>{{ $emp['gender'] }}</td>
                        <td>{{ $emp['dob'] }}</td>
                        <td>{{ $emp['address'] }}</td>
                        <td>{{ $emp['phone'] }}</td>
                        <td colspan="3">
                            <a href="#" class="btn btn-info" title="Preview"><i class="fa fa-eye"></i></a>
                            <a href="#" class="btn btn-warning" title="Edit"><i class="far fa-edit"></i></a>
                            <a href="#" class="btn btn-danger" title="Delete"><i class="fa fa-trash"></i></a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
   </div>
@stop

