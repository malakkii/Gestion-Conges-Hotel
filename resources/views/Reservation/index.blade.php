@extends('adminlte::page')
@section('plugins.Datatables',true)
@section('title')
    Home | industry Management System
@endsection
@section('content')
<div class="row">
        <div class="col-md-13 mx-auto">
            <div class="row my-8">
                <div class="col-md-4 mx-auto">
                    @include('layouts.alert')
                </div>
            </div>
            <div class="card my-8">
                <div class="card-header">
                    <h3 class="text-center ">
                       Réservations
                    </h3>
                </div>
                <div class="card-body">
                    <table id="mytable" class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Numéro</th>
                                <th>Nom </th>
                                <th>Téléphone</th>
                                <th>Addresse</th>
                                <th>Email</th>
                                <th>Hôtel </th>
                                <th>Ville</th>
                                <th>Début  </th>
                                <th>Fin  </th>
                                <th>personnes</th>
                                <th></th>
                            </tr>
                            </tr>
                            </tr>
                            </tr>
                        </thead>
                        <tbody>
@foreach($Reservation as  $key => $Reservation)
                                <tr>
                                    <td>{{$key+=1}}</td>
                                    <td>{{$Reservation->numagent}}</td>
                                    <td>{{$Reservation->name}}</td>
                                    <td>{{$Reservation->phone}}</td>
                                    <td>{{$Reservation->address}}</td>
                                    <td>{{$Reservation->villeH}}</td>
                                    <td>{{$Reservation->email}}</td>
                                    <td>{{$Reservation->hotel}}</td>
                                    <td>{{$Reservation->date1}}</td>
                                    <td>{{$Reservation->date2}}</td>
                                    <td>{{$Reservation->nbrperso}}</td>
                                    <td class="d-flex justify-content-center align-items-center">
                                        <a href="{{route('Reservation.show',$Reservation->numagent)}}"
                                            class="btn btn-sm btn-primary">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="{{route('Reservation.edit',$Reservation->numagent)}}"
                                        class="btn btn-sm btn-info mx-2">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <form id="{{$Reservation->numagent}}" action="{{route('Reservation.destroy',$Reservation->numagent)}}" method="GET">
                                            @csrf
                                            @method("delete")
                                        </form>
                                        <button onclick="deleteClient({{$Reservation->numagent}})"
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
      'reservation has been deleted.',
      'success'
    )
  }
})

        }
        </script>
        @endsection