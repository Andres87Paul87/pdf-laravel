<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\base;
use App\Models\form;
use App\Models\carga;
use \setasign\Fpdi\Fpdi;
//require 'src/autoload.php';

class CursoController extends Controller
{
    public function index(){
        return view('cursos.index');

    }

    public function create(){
        return view('cursos.create');
        
    }

    public function show(Request $request){
        //return view('cursos.show', compact('curso'));
        return $request->all();
        
    }

    public function store(Request $request){
        //return $request->all();

        $objform = new Form();
        $objform->nombre=$request->name;
        $objform->descripcion=$request->descripcion;
        $objform->estado=1;
        $objform->save();
        /* if ($objform)
            return response()->json(['message' =>'Post create succesfull','success' => true],201);
            

        else
            return response()->json(['message' =>'Error to create post'],500); */

        return redirect()->route('cursos.index',$objform);
    }

    public function update(Form $objform){
        //$objform = form::find($objform);
        //return $objform;
        return view('cursos.update', compact('objform'));
    }

    public function update2(Request $request, Form $objform){
        $objform->nombre=$request->name;
        $objform->descripcion=$request->descripcion;
        $objform->estado=2;
        $objform->save();
        
        return redirect()->route('cursos.index',$objform);
    }


    public function carga(){
        return view('cursos.carga');
        
    }

    public function carga2(Request $request, carga $objform){

        $objform->nombre=$request->name;
        $objform->documento=$request->documento;
        $objform->estado=1;

        if ($request->hasFile('documento')){
            $archivo=$request->file('documento');
            $archivo->move(public_path().'/Archivos/',$archivo->getClientOriginalName());
            $objform->documento=$archivo->getClientOriginalName();
           }
        $objform->save();
        
        return redirect()->route('cursos.index',$objform);
    }

    

    public function editarcarga(carga $objform2){
        //$objform = form::find($objform);
        //return $objform;
        return view('cursos.editar_carga', compact('objform2'));
    }

    public function editarcarga2(Request $request, carga $objform2){
        $objform2->nombre=$request->name;
        $objform2->documento=$request->documento;
        $objform2->estado=2;

        if ($request->hasFile('documento')){
            $archivo=$request->file('documento');
            $archivo->move(public_path().'/Archivos/',$archivo->getClientOriginalName());
            $objform2->documento=$archivo->getClientOriginalName();
           }
        $objform2->save();
        
        return redirect()->route('cursos.index',$objform2);
    }


    public function editarcarga3(Request $request, carga $objform2){

        $objform2->documento=$request->documento;
        $arc= $objform2->documento;
        $archivo = '\Archivos\\'.$arc;
        $filepath = public_path($archivo);
        $outputFilePath = public_path('ejemplo.pdf');
            
        $this->fillPDFFile($filepath,$outputFilePath);

        return response()->file($outputFilePath);
    }

    public function fillPDFFile($filepath,$outputFilePath){
        $fpdi = new Fpdi();
        $count = $fpdi->setSourceFile($filepath);
  
        for ($i=1; $i<=$count; $i++) {
            $template = $fpdi->importPage($i);
            $size = $fpdi->getTemplateSize($template);
            $fpdi->AddPage($size['orientation'], array($size['width'], $size['height']));
            $fpdi->useTemplate($template);
            $fpdi->setFont('Helvetica');
            $fpdi->Text(10, 10, 'ANDRES AVENDANO');
        }
        
        return  $fpdi->Output($outputFilePath,'F');  
    }
}