@extends('adminlte::page')
@section('title')
Factures | RH SERVICE
@endsection
@section('content_header')
   <h1></h1>
@endsection
@section('content')
<div class="container">
@include('layouts.alert')
    <div class="row ">
        <div class="col-md-9 mx-auto">
          <div class="card my-5">
            <div class="card-header">
                <div class="text-center font-wheight bold">
                    <h3>Editer la facture</h3>
                </div>
            </div>
    <div class="card-body">
        <form action="{{ route('Factures.update',$facture->bill_number) }}"  method="GET" class="mt-3">
        @csrf
        @method('PUT')
        <div class="form-group mb-3">
                <label for="bill_number">Numéro de la facture</label>
                <input type="number"class ="form-control"name="bill_number" placeholder="Numéro de la facture" value="{{old('bill_number',$facture->bill_number)}}">
            </div>
            <div class="form-group mb-3">
                <label for="sum">Montant</label>
                <input type="number"class ="form-control"name="sum" placeholder="Montant" value="{{old('sum',$facture->sum)}}">
            </div>
    
            <div class="form-group mb-3">
                <label for="client">L'agent</label>
                <input type="text"class ="form-control"name="client" placeholder="L'agent " value="{{old('client',$facture->client)}}">
            </div>
            <div class="form-group mb-3">
                <label for="achat">L'hotel</label>
                <input type="text"class ="form-control"name="achat" placeholder="L'hotel" value="{{old('achat',$facture->achat)}}">
            </div>
            <div class="form-group mb-3">
                <label for="date1">Date de début du séjour</label>
                <input type="date"class ="form-control"name="date1" placeholder="Date de début du séjour" value="{{old('date1',$facture->date1)}}">
            </div>
            <div class="form-group mb-3">
                <label for="date2">Date de fin du séjour</label>
                <input type="date"class ="form-control"name="date2" placeholder="Date de fin du séjour" value="{{old('date2',$facture->date2)}}">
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