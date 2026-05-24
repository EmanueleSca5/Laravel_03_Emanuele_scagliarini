<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MainController extends Controller
{
    public static $allArticle = [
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
        [
            "uri" => "school",
            "titolo" => "Scuola",
        ],
        [
            "uri" => "musica",
            "titolo" => "Musica",
        ],
        [
            "uri" => "programming",
            "titolo" => "Programmazione",
        ],

    ];

    public static function articoli(){
        return self::$allArticle;
    }

    public function mainRoute(){
        return view("main" , ["allArticle" => self::$allArticle]);
    }
}
