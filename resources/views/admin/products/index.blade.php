@extends('layouts.app')

@section('content')
<div class="container">
  <div class="row justify-content-around">
    <div class="col-md-12">
      <div class="card">
        <div class="card-header">{{ __('Productos') }}</div>

        <div class="card-body">
          <table id="datatable" class="table table-responsive-sm table-striped">
            <thead>
              <tr>
                <th>Nombre</th>
                <th>Descripcion</th>
                <th>Cantidad</th>
                <th>Area</th>
                <th>Marca</th>
                <th>Categorias</th>
                <th>Estado</th>
                <th>Acciones</th>
              </tr>
            </thead>
            <tbody>
              @foreach ($products as $p)
              <tr>
                <td>{{ $p->name }}</td>
                <td>{{ $p->description }}</td>
                <td>{{ $p->count }}</td>
                <td>{{ $p->area->name }}</td>
                <td>{{ $p->mark->name }}</td>
                <td>{{ $p->category->name }}</td>
                <td>{{ $p->statu->name }}</td>
                <td>Editar | Eliminar</td>
              </tr>
              @endforeach
            </tbody>
          </table>

        </div>
      </div>
    </div>
  </div>
</div>
@section('scripts')
<script src="{{URL::asset('js/datatable.js')}}"></script>
@endsection
@endsection