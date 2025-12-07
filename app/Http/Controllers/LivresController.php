<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class LivresController extends Controller
{
    public function index(){
        return view('livresPage');
    }
}