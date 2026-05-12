@extends('layout')
@section('title', 'Listado de articulos')
@section('contenido')

<div class="container pt-4">

    <table class="table">
        <thead>
            <tr>
                <th scope="col">#</th>
                <th scope="col">Título</th>
                <th scope="col">Descripcion</th>
                <th scope="col">Precio</th>
                <th scope="col">Lugar de compra</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($articulos as $articulo)



            <tr>
                <th>
                    <a href="/usuarios/show/{{ $articulo->id }}" class="btn btn-primary"><i class="bi bi-search"></i></a>
                    <a href="/usuarios/edit/{{ $articulo->id }}" class="btn btn-success"><i class="bi bi-pencil-square"></i></a>
                    <a href="/articulos/destroy/{{ $articulo->id }}" class="btn btn-danger"><i class="bi bi-trash"></i></a>

                </th>
                <td>{{ $articulo->titulo }}</td>
                <td>{{ $articulo->descripcion }}</td>
                <td>{{ $centrosTuristicosLanzarote[$articulo->lugar] }}</td>
                <td>{{ $articulo->fecha_compra }}</td>
            </tr>
            @endforeach

            {{ $articulos->links() }}



        </tbody>
    </table>

    <a class="btn btn-primary" href="{{ route('articulos.create') }}">Nuevo articulo</a>



</div>

@endsection