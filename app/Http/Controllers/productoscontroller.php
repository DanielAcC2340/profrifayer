<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class productoscontroller extends Controller
{
    public function index(){
        return "seccion de productos";
    }
    public function create(){
        return "carrito activo";
    }
    public function show($prod){
        return view("productos.show"
        compact("prod"));
    }
}
