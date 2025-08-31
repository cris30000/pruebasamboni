<?php

namespace App\Http\Controllers;

use App\Models\Rol;
use Illuminate\Http\Request;

class RolController extends Controller
{
    //
    public function index(){
        return "Listado de roles";
    }
    public function show($name){
        return "Mostrando el rol: ".$name;
    }
    public function create(){
        return view('frm_rol');
    }
    public function store(Request $request){
        $name=$request->name;

        $resul = new Rol();
        $resul->name=$request->name;
        $resul->save();
        return $resul;

    }
}
