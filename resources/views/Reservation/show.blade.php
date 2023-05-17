@extends('adminlte::page')
@section('title')
    Réservations | RH service
@endsection
@section('content_header')
<center>
   <h1>Les informations de la réservation</h1>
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
                    <h3></h3>
                </div>
            </div>
    <div class="card-body">

            <div class="form-group mb-3">
                <label for="numagent">Numéro de l'agent</label>
                <input type="number" disabled class ="form-control rounded-0"name="numagent" placeholder="Numéro de l'agent" value="{{$Reservation->numagent}}">
            </div>
            <div class="form-group mb-3">
                <label for="name">Nom</label>
                <input type="text"  disabled class ="form-control rounded-0"name="name" placeholder="Nom" value="{{$Reservation->name}}">
            </div>
        
            <div class="form-group mb-3">
                <label for="phone">Numéro de téléphone</label>
                <input type="number"disabled class ="form-control rounded-0"name="phone" placeholder="phone number" value="{{$Reservation->phone}}">
            </div>
            <div class="form-group mb-3">
                <label for="address">Addresse</label>
                <input type="text"disabled class ="form-control rounded-0"name="address" placeholder="address" value="{{$Reservation->address}}">
            </div>
            <div class="form-group mb-3">
                <label for="email">Email</label>
                <input type="text"disabled class ="form-control rounded-0"name="email" placeholder="email" value="{{$Reservation->email}}">
            </div>
            <div class="form-group mb-3">
                <label for="villeH">ville</label>
                <input type="text"  disabled class ="form-control rounded-0"name="villeH" placeholder="ville" value="{{$Reservation->villeH}}">
            </div>
        
            <div class="form-group mb-3">
                <label for="hotel">hotel</label>
                <input type="text"disabled class ="form-control rounded-0"name="hotel" placeholder="hotel" value="{{$Reservation->hotel}}">
            </div>
            <div class="form-group mb-3">
                <label for="date1">Addresse</label>
                <input type="text"disabled class ="form-control rounded-0"name="date1" placeholder="address" value="{{$Reservation->date1}}">
            </div>
            <div class="form-group mb-3">
                <label for="date2">Email</label>
                <input type="text"disabled class ="form-control rounded-0"name="date2" placeholder="email" value="{{$Reservation->date2}}">
            </div>
            <div class="form-group mb-3">
                <label for="nbrperso">Email</label>
                <input type="text"disabled class ="form-control rounded-0"name="nbrperso" placeholder="email" value="{{$Reservation->nbrperso}}">
            </div>
          </div>
          </div>
        </div>
    </div>
</div>
@endsection