@extends('layouts.plantillas')
@section('title','Cursos carga')

@section('content')
    <h1>Formulario de Actualización</h1>
    

    <form action = "{{route('cursos.editarcarga2', $objform2)}}" method="POST" enctype="multipart/form-data">

        @csrf
        @method('put')

        <label>
            Nombre:
            <input type="text" name="name" value="{{$objform2->nombre}}">
        </label>
        <br>
        <br>
        <label>
            Documento:
            <input type="text" name="documento" value="{{$objform2->documento}}">
        </label>
        <br>
        <br>
        
        <div class="input-upload">
                            <label>Subir Documento</label>
                            <br><input type="file" name="documento" id="upload">
        <br>
        <br>
        <?php
        $valor="";
      
        $docu="Archivos/{$objform2->documento}";
        echo $docu;
       
        //$base = base64_encode($docu);
        $valor ="<iframe src='data:application/pdf;base64,". base64_encode(file_get_contents($docu)) ."' width='50%' height='400'></iframe>";
                    
        echo $valor;
        ?>
        <br>
        <br>
        <button type="submit">Actualizar</button>
        
    </form>


    <form action = "{{route('cursos.editarcarga3', $objform2)}}" method="POST" enctype="multipart/form-data">

        @csrf
        @method('put')

        <input type="hidden" name="documento" value="{{$objform2->documento}}">
        <br>
        <button type="submit">Generar Secuencial</button>
        
    </form>
@endsection