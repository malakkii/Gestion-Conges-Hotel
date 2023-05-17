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
                    <h3>Editer l'agent</h3>
                </div>
            </div>
    <div class="card-body">
        <form action="{{ route('clients.update',$client->client_number) }}"  method="GET" class="mt-3">
        @csrf
        @method('PUT')
            <div class="form-group mb-3">
                <label for="client_number">Numéro agent</label>
                <input type="number"class ="form-control"name="client_number" placeholder="client_number" value="{{old('client_number',$client->client_number)}}">
            </div>
            <div class="form-group mb-3">
                <label for="Nom">Nom</label>
                <input type="text"class ="form-control"name="name" placeholder="name" value="{{old('name',$client->name)}}">
            </div>
            <div class="form-group mb-3">
                <label for="phone">Téléphone</label>
                <input type="number"class ="form-control"name="phone" placeholder="phone" value="{{old('phone',$client->phone)}}">
            </div>
            <div class="form-group mb-3">
                <label for="address">Adresse</label>
                <input type="text"class ="form-control"name="address" placeholder="address" value="{{old('address',$client->address)}}">
            </div>
            <div class="form-group mb-3">
                <label for="Email">Email</label>
                <input type="Email"class ="form-control"name="Email" placeholder="Email" value="{{old('Email',$client->Email)}}">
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