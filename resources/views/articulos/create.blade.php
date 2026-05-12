@extends('layout')
@section('title', 'Formulario de articulo')
@section('contenido')

<div class="container pt-4">
    <ul>
        @foreach ($errors->all() as $error)
        <li class="text-danger">{{ $error }}</li>
        @endforeach
    </ul>

    @if($datos['exito'])

    <p class="alert alert-success"> {{ $datos['exito'] }} </p>

    @endif



    <form action="/articulos/{{ $oper }}" method="POST">

        @csrf

        <input name="id" type="hidden" value="{{ $articulo->id }}" />
        <div class="mb-3">
            <label for="idtitulo" class="@error('titulo') text-danger @enderror form-label">Título</label>
            <input {{ $disabled }} value="{{ old('titulo', $articulo->titulo) }}" type="text" name="titulo" class="@error('titulo') is-invalid @enderror form-control" id="idtitulo" aria-describedby="articulosHelp">
            @error('titulo')
            <span class="text-danger">{{ $message }}</span>
            @enderror
            <div id="articulosHelp" class="form-text">El título del artículo.</div>
        </div>

        <div class="mb-3">
            <label for="iddescripcion" class="@error('descripcion') text-danger @enderror form-label">Descripción</label>
            <textarea {{ $disabled }} class="@error('descripcion') is-invalid @enderror form-control" name="descripcion" id="iddescripcion" rows="4">{{ old('descripcion', $articulo->descripcion) }}</textarea>
            @error('descripcion')
            <span class="text-danger">{{ $message }}</span>
            @enderror
            <div id="descripcionHelp" class="form-text">Descripción del artículo.</div>
        </div>
        <div class="mb-3">

            <label for="idprecio" class="@error('precio') text-danger @enderror form-label">Precio</label>
            <input {{ $disabled }} value="{{ old('precio', $articulo->precio) }}" type="text" name="precio" class="@error('precio') is-invalid @enderror form-control" id="idprecio" aria-describedby="precioHelp">
            @error('precio')
            <span class="text-danger">{{ $message }}</span>
            @enderror
            <div id="precioHelp" class="form-text">Precio del artículo.</div>
        </div>

        <div class="mb-3">

            <label for="idlugar" class="@error('lugar') text-danger @enderror form-label">Lugar de compra</label>
            <select {{ $disabled }} class="@error('lugar') is-invalid @enderror form-select" id="idlugar" name="lugar" aria-describedby="lugarHelp">
                @foreach ($centrosTuristicosLanzarote as $clave => $texto)
                @php
                $selected = $clave == old('lugar', $articulo->lugar) ? 'selected' : '';
                @endphp
                <option value="{{ $clave }}" {{ $selected }}>{{ $texto }}</option>
                @endforeach
            </select>
            @error('lugar')
            <span class="text-danger">{{ $message }}</span>
            @enderror
            <div id="lugarHelp" class="form-text">Lugar de compra del artículo.</div>
        </div>

        @if ($oper == 'show')
        <div class="mb-3">
            <label class="form-label">Fecha de compra</label>
            <input type="text" class="form-control" value="{{ $articulo->fecha_compra }}" disabled />
        </div>
        @endif

        @if ($oper == 'create' || $oper == 'edit')
        <button type="submit" class="btn btn-primary">Guardar</button>
        @endif

        @if ($oper == 'destroy')
        <button type="submit" class="btn btn-danger">Eliminar articulos</button>
        @endif
    </form>

    <a class="btn btn-info mt-3" href="{{ route('articulos.index') }}">Volver</a>
</div>
@endsection