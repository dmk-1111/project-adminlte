@extends('adminlte::page')

@section('content_header')
    <h1 class="mb-5">Profile</h1>
@stop

@section('content')
    <style>
        @import url(https://fonts.googleapis.com/css?family=Roboto);

        body {
            background: #e9ead6;
            margin: 0 0 0 0;
        }

        .profile {
            width: 25em;
            height: 23em;
            background: #FFF;
            position: absolute;
            left: 272px;
            top: 5em;
            bottom: 0;
            margin: auto;
            border-radius: 0.51em;
            box-shadow: 0px 5px 10px rgba(0, 0, 0, 0.5);
        }

        .content {
            width: 25em;
            height: 30em;
        }

        .profilePic {
            width: 12em;
            height: 12em;
            margin: auto;
            margin-top: -6em;
            background: url(http://celebrityinside.com/wp-content/uploads/2014/09/George-Clooney.jpeg);
            background-size: cover;
            border-radius: 50%;
            box-shadow: 0px 0px 0px 4pt #FFF;
        }

        .profile h3 {
            color: #03315c;
            font-family: 'Roboto', sans-serif;
            text-align: center;
            font-size: 1.6em;
            margin-bottom: 0;
        }

        .profile h4 {
            color: #56013d;
            font-family: 'Roboto', sans-serif;
            text-align: center;
            font-size: 1em;
            margin-top: 0.5em;
        }

        .profile p {
            width: 15em;
            height: 5em;
            font-size: 1.2em;
            margin: auto;
            font-family: 'Roboto', sans-serif;
            color: rgba(0, 0, 0, 0.6);
            margin-top: 1.5em;
        }
    </style>
    <div class="profile">
        <div class="content">
            <div class="profilePic"></div>
            <h3>George Clooney</h3>
            <h4>Student web designer</h4>
            <p>I am a student from Sweden that designs and
                develops websites for the world
                wide web
            </p>
            <hr>
            <div class="back d-flex justify-content-end align-items-center px-3">
                <a href="{{ url('/admin/settings/change-password') }}" class="btn btn-primary">Change Password</a>
            </div>
        </div>
    </div>
@stop
