<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;

class PostController extends Controller
{
    //
    public function index(){
        return " VEAMOS ALGUNOS POST";
    }
    public function show($name){
        return "Mostrando el post: ".$name;
    }
    public function create(){
        return view('frm_post');
    }
    public function store(Request $request){
        $name=$request->name;
        $body=$request->body;


        $resul = new Post();
        $resul->name=$request->name;
        $resul->body=$request->body;
        $resul->save();
        return $resul;

    }

}
