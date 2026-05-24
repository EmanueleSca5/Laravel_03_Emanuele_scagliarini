<?php

namespace App\Http\Controllers;
use App\Http\Controllers\MainController;
use Illuminate\Http\Request;

class ArtDetailsController extends Controller
{
    public function artRoute($dettaglio){
        $articles = MainController::$allArticle;
        foreach($articles as $articolo){
            if($dettaglio == $articolo["uri"]){

                return view("articleDetails/dettagli" , ["details" => $articolo]);
            }
        }
    }
}
