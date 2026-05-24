<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomepageController extends Controller
{
    public $articoli = [
        [
            "uri" => "sport",
            "titolo" => "Sport",
        ],
        [
            "uri" => "gaming",
            "titolo" => "Gaming",
        ],
        [
            "uri" => "formazione",
            "titolo" => "Formazione",
        ],
    ];

    public function homeRoute(){
        return view("welcome", ["articoli" => $this->articoli]);
    }


}
