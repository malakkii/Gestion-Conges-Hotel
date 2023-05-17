@extends('adminlte::page')
@section('plugins.Datatables',true)

@section('title')
    Factures |RH SERVICE
@endsection

@section('content')
<!--<a href = "Factures/create"class="btn btn-success btn-sn-me-3" >  Add</a>-->
<div class="row">

        <div class="col-md-12 mx-auto">
    
            <div class="row my-8">

                <div class="col-md-7 mx-auto">

                    @include('layouts.alert')
                </div>
               
                
            </div>
            <div class="card my-4">
                <div class="card-header">
                    <h3 class="text-center ">
                    Les factures
                    </h3>
                </div>
                <div class="card-body">
                    <table id="table" class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Numéro de la facture</th>
                                <th>Montant</th>
                                <th>L'agent</th>
                                <th>L'hotel</th>
                                <th>Début</th>
                                <th>Fin</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($factures as $key => $Facture)
                                <tr>
                                    <td>{{$key+=1}}</td>
                                    <td>{{$Facture->bill_number}}</td>
                                    <td>{{$Facture->sum}}</td>
                                    <td>{{$Facture->client}}</td>
                                    <td>{{$Facture->achat}}</td>
                                    <td>{{$Facture->date1}}</td>
                                    <td>{{$Facture->date2}}</td>
                                    <td class="d-flex justify-content-center align-items-center">
                                        <a href="{{route('Factures.show',$Facture->bill_number)}}"
                                            class="btn btn-sm btn-primary">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="{{route('Factures.edit',$Facture->bill_number)}}"
                                            class="btn btn-sm btn-info mx-2">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <form id="{{$Facture->bill_number}}" action="{{route('Factures.destroy',$Facture->bill_number)}}" method="GET">
                                            @csrf
                                            @method("delete")
                                        </form>
                                        <button onclick="deleteFacture({{$Facture->bill_number}})"
                                            type="submit" class="btn btn-sm btn-danger">
                                            <i class="fa fa-minus-circle"></i>
                                        </button>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@stop

@section('css')

@stop
@section('js')
    <script>
        $(document).ready( function () {
            $('#table').DataTable({
                dom: 'Bfrtip',
                buttons: [
                    'copy', 'excel', 'csv', 'pdf', 'print', 
                ]
            });
        });
      
    </script>
     @if(session()->has("success"))
        <script>
            Swal.fire({
                icon: 'success',
                title: "{{session()->get('success')}}",
                showConfirmButton: false,
                timer: 3500
            });
        </script>
    @endif
    <script>
    function deleteFacture(id){
            Swal.fire({
  title: 'Are you sure?',
  text: "You won't be able to revert this!",
  icon: 'warning',
  showCancelButton: true,
  confirmButtonColor: '#3085d6',
  cancelButtonColor: '#d33',
  confirmButtonText: 'Yes, delete it!'
}).then((result) => {
  if (result.isConfirmed) {
    document.getElementById(id).submit();
    Swal.fire(
      'Deleted!',
      'bill has been deleted.',
      'success'
    )
  }
})

        }
        </script>
        @endsection
       