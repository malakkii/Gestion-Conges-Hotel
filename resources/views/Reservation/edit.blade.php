@extends('adminlte::page')


@section('title')
   Réservations | RH SERVICE
@endsection

@section('content')
<div class="container">
@include('layouts.alert')
    <div class="row ">
        <div class="col-md-9 mx-auto">
          <div class="card my-5">
            <div class="card-header">
                <div class="text-center font-wheight bold ">
                    <h3>Editer la réservation</h3>
                </div>
            </div>
    <div class="card-body">
        <form action="{{ route('Reservation.update',$Reservation->numagent)}}"  method="GET" class="mt-3">
        @csrf
        @method('PUT')
            <div class="form-group mb-3">
                <label for="numagent">Numéro de l'agent</label>
                <input type="number"class ="form-control"name="numagent" placeholder="numagent" value="{{old('numagent',$Reservation->numagent)}}">
            </div>
            <div class="form-group mb-3">
                <label for="Nom">Nom</label>
                <input type="text"class ="form-control"name="name" placeholder="name" value="{{old('name',$Reservation->name)}}">
            </div>
            <div class="form-group mb-3">
                <label for="phone">Téléphone</label>
                <input type="number"class ="form-control"name="phone" placeholder="phone" value="{{old('phone',$Reservation->phone)}}">
            </div>
            <div class="form-group mb-3">
                <label for="address">Addresse</label>
                <input type="text"class ="form-control"name="address" placeholder="address" value="{{old('address',$Reservation->address)}}">
            </div>
            <div class="form-group mb-3">
                <label for="date1">Date de début du séjour</label>
                <input type="date"class ="form-control"name="date1" placeholder="date1" value="{{old('date1',$Reservation->date1)}}">
            </div>
            <div class="form-group mb-3">
                <label for="date2">Date de fin du séjour</label>
                <input type="date"class ="form-control"name="date2" placeholder="date2" value="{{old('date2',$Reservation->date2)}}">
            </div>
            <div class="form-group mb-3">
                <label for="villeH">Ville</label>
                <input type="text"class ="form-control"name="villeH" placeholder="villeH" value="{{old('villeH',$Reservation->villeH)}}">
            </div>
            <div class="form-group mb-3">
                <label for="hotel">Hotel</label>
                <input type="text"class ="form-control"name="hotel" placeholder="hotel" value="{{old('hotel',$Reservation->hotel)}}">
            </div>
            <div class="form-group mb-3">
                <label for="nbrperso">Nombre de personne</label>
                <input type="number"class ="form-control"name="nbrperso" placeholder="nbrperso" value="{{old('nbrperso',$Reservation->nbrperso)}}">
            </div>
            <div class="form-group mb-3">
                <label for="email"> Email</label>
                <input type="email"class ="form-control"name="email" placeholder="email" value="{{old('email',$Reservation->email)}}">
            </div>
            <div class="form-group">
                <center>
                <button type ="submit" class="btn btn-success">
                    Editer
                </button>
</center>
            </div>
        </form>
    </div>
          </div>
          </div>
        </div>
    </div>
</div>
@endsection