@extends('layouts.plantillas')
@section('title','Cursos create')

@section('content')
    <h1>Formulario</h1>

    

    <form action = "{{route('cursos.store')}}" method="POST">

        
        @csrf
    
        <label>
            Nombre:
            <input type="text" name="name">
        </label>
        <br>
        <br>
        <label>
            Descripcion:
            <textarea type="text" rows="5" name="descripcion"></textarea>
        </label>
        <br>
        <button type="submit">Envio</button>
    </form>
@endsection