@extends('adminlte::page')

@section('plugins.Datatables',true)

@section('title')
    Home | RH Management System
@endsection
@section('content_header')
   <h1></h1>
@endsection
@section('content')

<div class="container">
    <div class="row my-5">
        <div class="col-lg-3 col-6">
            <div class="small-box bg-success">
<div class="inner">
<h3>{{\App\Models\Client::count()}}</h3>
<p>Agents</p>
</div>            
<div class="icon">
    <i class="fa fa-user-secret"></i>
</div>
<a href="{{url('admin/clients')}}" class="small-box-footer">
    See More<i class="fas fa-arrow-circle-right"></i>
</a>
            </div>
        </div>
        <div class="col-lg-3 col-6">
            <div class="small-box bg-success">
<div class="inner">
<h3>{{\App\Models\Factures::count()}}</h3>
<p>Factures</p>
</div>            
<div class="icon">
    <i class="fa fa-credit-card"></i>
</div>
<a href="{{url('admin/Factures')}}" class="small-box-footer">
See More<i class="fas fa-arrow-circle-right"></i>
</a>
            </div>
        </div>
        <div class="col-lg-3 col-6">
            <div class="small-box bg-success">
<div class="inner">
<h3>{{\App\Models\Hotels::count()}}</h3>
<p>Hotels</p>
</div>            
<div class="icon">
    <i class="fa fa-bed"></i>
</div>
<a href="{{url('admin/Hotels')}}" class="small-box-footer">
See More<i class="fas fa-arrow-circle-right"></i>
</a>
            </div>
        </div>
        <div class="col-lg-3 col-6">
            <div class="small-box bg-success">
<div class="inner">
<h3>{{\App\Models\Factures::count()}}</h3>
<p>Réservations</p>
</div>            
<div class="icon">
    <i class="fa fa-registered"></i>
</div>
<a href="{{url('admin/Reservation')}}" class="small-box-footer">
See More<i class="fas fa-arrow-circle-right"></i>
</a>
            </div>
        </div>
    </div>
</div>
<div class="card">
<div class="card-header">
<h3 class="card-title">
<i class="ion ion-clipboard mr-1"></i>
To Do List
</h3>
<div class="card-tools">
<a href="{{url('todo/create')}}" class="btn btn-outline-success">
                     Ajouter
                    </a>

</div>
</div>

<div class="card-body">
<ul class="todo-list" data-widget="todo-list">
<li>

<span class="handle">
<i class="fas fa-ellipsis-v"></i>
<i class="fas fa-ellipsis-v"></i>
</span>

<div class="icheck-primary d-inline ml-2">
<input type="checkbox" value="" name="todo1" id="todoCheck1">
<label for="todoCheck1"></label>
</div>
@foreach ($todo as $key => $todo)
<span class="text">{{$todo->contenu}}</span>

<small class="badge badge-danger"><i class="far fa-clock"></i>{{$todo->time}}</small>

<div class="tools">
<i class="fas fa-edit"></i>
<i class="fas fa-trash-o"></i>
</div>
</li>
<li>
</ul>
@endforeach
</div>


@endsection

