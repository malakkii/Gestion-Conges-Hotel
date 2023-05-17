@extends('layouts.app')
@section('title')
    client Management System | Login
@endsection
@section('content')
   <style>
    h3{
    font-size: 80px;
    text-transform: capitalize;
    font-family: 'Dancing Script', cursive;
    }
    body{
    background: url(/pics/imgs.jpg);
    background-repeat: no-repeat;
    background-size: cover;
    }
a{
    background:white;

}
    </style>
<!--<div class="container"  >
    <div class="row my-5">
        <div class="col md-6-mx-auto">
        <div class="card">
               <div class="card-header bg-success">-->
                    <center>
                    <h3 class="p-2 ">Welcome </h3>
                    </center>
                </div>
                <div class="card-body " >
                    
                @guest
                    <center>
                    <a href="{{url('/login')}}" class="btn btn-outline-success">
                        Login
                    </a>
                   </center>
                    @endguest
                    @auth
                    <a href="{{url('admin/home')}}" class="btn btn-outline-success">
                        Home
                    </a>
                    @endauth

             <!--   </div>
            </div>
            </div>
        </div>
    </div>
</div>-->

@endsection