@extends('adminlte::page')

@section('plugins.Datatables',true)

@section('title')
    Home | RH Service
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
<h3></h3>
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
<h3>{{\App\Models\Reservation::count()}}</h3>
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
@endsection

