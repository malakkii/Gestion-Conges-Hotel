@extends('adminlte::page')
@section('title')
    Factures | RH service
@endsection
@section('content_header')
<center>
   <h1></h1>
</center>
@endsection
@section('content')
<div class="container">
@include('layouts.alert')
    <div class="row ">
        <div class="col-md-9 mx-auto">
          <div class="card my-5">
            <div class="card-header">
                <div class="text-center font-wheight bold ">
                    <h3>Facture</h3>
                </div>
            </div>
    <div class="card-body">

            <div class="form-group mb-3">
                <label for="bill_number">Numéro de la facture</label>
                <input type="number" disabled class ="form-control rounded-0"name="bill_number" placeholder="bill_number " value="{{ $facture->bill_number}}">
            </div>
            <div class="form-group mb-3">
                <label for="sum">Montant</label>
                <input type="number"  disabled class ="form-control rounded-0"name="sum" placeholder="fullname" value="{{$facture->sum}}">
            </div>
            <div class="form-group mb-3">
                <label for="client">L'agent</label>
                <input type="text"disabled class ="form-control rounded-0"name="client" placeholder="phone number" value="{{$facture->client}}">
            </div>
            <div class="form-group mb-3">
                <label for="achat">L'hotel</label>
                <input type="text"disabled class ="form-control rounded-0"name="achat" placeholder="address" value="{{$facture->achat}}">
            </div>
            <div class="form-group mb-3">
                <label for="date1">Date de début du séjour</label>
                <input type="date"disabled class ="form-control rounded-0"name="date1" placeholder="city" value="{{$facture->date1}}">
            </div>
            <div class="form-group mb-3">
                <label for="date2">Date de fin du séjour</label>
                <input type="date"disabled class ="form-control rounded-0"name="date2" placeholder="city" value="{{$facture->date2}}">
            </div>
          </div>
          </div>
        </div>
    </div>
</div>
@endsection