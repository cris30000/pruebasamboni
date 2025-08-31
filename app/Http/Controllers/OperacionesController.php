<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Result;

class OperacionesController extends Controller


{

  public function menu(){
    return view('menu');
  }
  public function inicio(){
    return view('inicio');
  }
    public function sumar($num1,$num2){

        $resultado=$num1+$num2;

        return ($resultado);

    }

    public function frmcuadratica(){

        return view('frm_cuadratica');

    }

    public function cuadratica(Request $request){


           $a= $request->a;
           $b= $request->b;
           $c= $request->c;

           $ecu1=$b*$b-(4*$a*$c);

           $raiz=sqrt($ecu1);

          if($ecu1>0 && $a!=0){

            $x1=(-$b+$raiz)/(2*$a);
            $x2=(-$b-$raiz)/(2*$a);

            // echo "x1 es: $x1 <br> ";
            // echo "x2 es: $x2";

          }
          else{

            echo "Ingrese otros valores...";

          }

          $resul = new Result();

          $resul->a=$request->a;
          $resul->b=$request->b;
          $resul->c=$request->c;
          $resul->x1=$x1;
          $resul->x2=$x2;
          $resul->Save();
          return $resul;


    }
   
    function frmmultiplicar(){

        return view('frm_multiplicar');

    } 

    function tablamultiplicar(Request $request){

        echo "<h3>Tabla de multiplicar del numero $request </h3>";
        $num=$request->num;
        $resul=0;
        

        for($i=1;$i<=10;$i++){

            $resul=$num*$i;
            echo "$num x $i = $resul <br>";

        }

    } 
    



}