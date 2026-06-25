@extends('layouts.plantillas')
@section('title','Cursos update')

@section('content')
    <h1>Formulario Update</h1>

    <form action = "{{route('cursos.update2', $objform)}}" method="post">
        
        @csrf
        @method('put')
    
        <label>
            Nombre:
            <input type="text" name="name" value="{{$objform->nombre}}">
        </label>
        <br>
        <br>
        
        <label>
            Descripcion:
            <textarea name="descripcion" rows="5"> 
                {{$objform->descripcion}}
            </textarea>
            
        </label>
        <br>
        <button type="submit">Actualiza Envio</button>
    </form>
@endsection