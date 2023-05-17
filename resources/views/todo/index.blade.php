<div class="card">
<div class="card-header">
<h3 class="card-title">
<i class="ion ion-clipboard mr-1"></i>
To Do List
</h3>
<div class="card-tools">
<a href="{{url('admin/todo/create')}}" class="btn btn-outline-success">
                     Ajouter
                    </a>

</div>
</div>

<div class="card-body">
<ul class="todo-list" data-widget="todo-list">
<li>

<span class="handle">
<i class="fas fa-ellipsis-v"></i>
<i class="fas fa-ellipsis-v"></i>
</span>

<div class="icheck-primary d-inline ml-2">
<input type="checkbox" value="" name="todo1" id="todoCheck1">
<label for="todoCheck1"></label>
</div>
@foreach ($todo as $key => $todo)
<span class="text">{{$todo->contenu}}</span>

<small class="badge badge-danger"><i class="far fa-clock"></i>{{$todo->time}}</small>

<div class="tools">
<i class="fas fa-edit"></i>
<i class="fas fa-trash-o"></i>
</div>
</li>
<li>
</ul>
@endforeach
</div>

