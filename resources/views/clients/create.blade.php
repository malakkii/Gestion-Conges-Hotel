@extends('adminlte::page')
@section('title')
    Agents | RH SERVICE
@endsection
@section('content')
<div class="container">
@include('layouts.alert')
    <div class="row ">
        <div class="col-md-9 mx-auto">
          <div class="card my-5">
            <div class="card-header">
                <div class="text-center font-wheight bold ">
                    <h3>Ajouter un agent</h3>
                </div>
            </div>
    <div class="card-body">
        <form action="{{route('clients.store')}}" method="GET" class="mt-3">
            @csrf
            <div class="form-group mb-3">
                <label for="client_number">Numéro de l'agent</label>
                <input type="number"class ="form-control"name="client_number" placeholder="Numéro de l'agent" value="{{old('client_number')}}">
            </div>
            <div class="form-group mb-3">
                <label for="name">Nom</label>
                <input type="text"class ="form-control"name="name" placeholder="Nom" value="{{old('name')}}">
            </div>
    
            <div class="form-group mb-3">
                <label for="phone">Téléphone</label>
                <input type="number"class ="form-control"name="phone" placeholder="Téléphone " value="{{old('phone')}}">
            </div>
            <div class="form-group mb-3">
                <label for="address">Adresse</label>
                <input type="text"class ="form-control"name="address" placeholder="Addresse" value="{{old('address')}}">
            </div>
            <div class="form-group mb-3">
                <label for="Email">Email</label>
                <input type="text"class ="form-control"name="Email" placeholder="Email" value="{{old('Email')}}">
            </div>
            <div class="form-group">
                <center>
                <button type ="submit" class="btn btn-success">
                    Ajouter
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

