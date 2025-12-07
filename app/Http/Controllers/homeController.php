<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class homeController extends Controller
{
    // function pour afficher la page d'acceuil
    public function index(){
        return view('homePage');
    }
}