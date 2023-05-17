<!--@if($errors->any())
    <ul class="list-group">
        @foreach ($errors->all() as $error)
            <li class="list-group-item text-danger border border-danger rounded-0 mb-1">
                {{$error}}
            </li>
        @endforeach
    </ul>
@endif
-->
@if($errors->any())
<div class="row my-4">
   <div class="col-md-6 mx-auto">
   @foreach ($errors->all() as $error)
   <div class="alert alert-danger">
    {{$error}}
   </div>
   @endforeach
   </div> 
</div>
@endif