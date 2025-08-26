<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    //adicionamos categorias como artes graficas, musica, deportes, etc
    //y cada categoria tiene muchos productos
    public function index(){
        return "Listado de categorias";
    }
    public function show($name){


        return "Mostrando la categoria: ".$name;
    }
    public function create(){
        return view('frm_categoria');
    }
    public function store(Request $request){
        $name=$request->name;
        return "Guardando la categoria: ".$name;    

    $resul = new Category();

          $resul->name=$request->name;
         
          $resul->Save();
          return $resul;

}

}