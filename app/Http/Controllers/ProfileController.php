<?php

namespace App\Http\Controllers;

use App\Models\Profile;

use Illuminate\Http\Request;

class ProfileController extends Controller
{
    //funcion para profiles
    public function index(){
        return "Listado de profiles";
    }
    public function show($name){
        return "Mostrando profiles: ".$name;
    }
    public function create(){
        return view('frm_profiles');
    }
    public function store(Request $request){
        $titulo=$request->titulo;
        $biografia=$request->biografia;
        $website=$request->website;

        $resul = new Profile();
        $resul->titulo=$request->titulo;
        $resul->biografia=$request->biografia;
        $resul->website=$request->website;

        $resul->save();
        return $resul;

    }


}
