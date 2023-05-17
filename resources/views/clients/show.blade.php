@extends('adminlte::page')
@section('title')
Agents | RH SERVICE
@endsection
@section('content_header')
<center>
   <h1>Les informations de l'agent</h1>
</center>
@endsection
@section('content')
<div class="container">
@include('layouts.alert')
    <div class="row ">
        <div class="col-md-9 mx-auto">
          <div class="card my-5">
            <div class="card-header">
                <div class="text-center font-wheight bold text-uppercase">
                    <h3>{{$client->fullname}}</h3>
                </div>
            </div>
    <div class="card-body">

            <div class="form-group mb-3">
                <label for="registration_number">Numéro de l'agent</label>
                <input type="number" disabled class ="form-control rounded-0"name="registration_number" placeholder="registration number" value="{{$client->registration_number}}">
            </div>
            <div class="form-group mb-3">
                <label for="fullname">Nom</label>
                <input type="text"  disabled class ="form-control rounded-0"name="fullname" placeholder="fullname" value="{{$client->fullname}}">
            </div>
        
            <div class="form-group mb-3">
                <label for="phone">Numéro de téléphone</label>
                <input type="number"disabled class ="form-control rounded-0"name="phone" placeholder="phone number" value="{{$client->phone}}">
            </div>
            <div class="form-group mb-3">
                <label for="address">Adresse</label>
                <input type="text"disabled class ="form-control rounded-0"name="address" placeholder="address" value="{{$client->address}}">
            </div>
            <div class="form-group mb-3">
                <label for="city">Email</label>
                <input type="text"disabled class ="form-control rounded-0"name="city" placeholder="city" value="{{$client->Email}}">
            </div>
          </div>
          </div>
        </div>
    </div>
</div>
@endsection