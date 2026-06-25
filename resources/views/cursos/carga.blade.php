@extends('layouts.plantillas')
@section('title','Cursos carga')

@section('content')
    <h1>Formulario</h1>


    <form action = "{{route('cursos.carga2')}}" method="POST" enctype="multipart/form-data">

        @csrf

        <label>
            Nombre:
            <input type="text" name="name">
        </label>
        <br>
        <br>
        <div class="input-upload">
                            <label>Subir Documento</label>
                            <br><input type="file" name="documento" id="upload" required>
        <br>
        <br>
        <button type="submit">Enviar</butto>
    </form>
@endsection