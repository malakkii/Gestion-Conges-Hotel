@extends('adminlte::page')
@section('plugins.Datatables',true)
@section('title')
Agents | RH SERVICE
@endsection
@section('content')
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
                       Les agents
                    </h3>
                </div>
                <div class="card-body">
                    <table id="mytable" class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Numéro agent</th>
                                <th>Nom</th>
                                <th>Téléphone</th>
                                <th>Adresse</th>
                                <th>Email</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($clients as $key => $client)
                                <tr>
                                    <td>{{$key+=1}}</td>
                                    <td>{{$client->client_number}}</td>
                                    <td>{{$client->name}}</td>
                                    <td>{{$client->phone}}</td>
                                    <td>{{$client->address}}</td>
                                    <td>{{$client->Email}}</td>
                                    <td class="d-flex justify-content-center align-items-center">
                                        <a href="{{route('clients.show',$client->client_number)}}"
                                            class="btn btn-sm btn-primary">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="{{route('clients.edit',$client->client_number)}}"
                                        class="btn btn-sm btn-info mx-2">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <form id="{{$client->client_number}}" action="{{route('clients.destroy',$client->client_number)}}" method="GET">
                                            @csrf
                                            @method("DELETE")
                                        </form>
                                        <button onclick="deleteClient({{$client->client_number}})"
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
            $('#mytable').DataTable({
                dom: 'Bfrtip',
                buttons: [
                    'copy', 'excel', 'csv', 'pdf', 'print', 'colvis'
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
    function deleteClient(id){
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
      'client has been deleted.',
      'success'
    )
  }
})

        }
        </script>
        @endsection
       