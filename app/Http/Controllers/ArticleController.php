<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ArticleController extends Controller
{
    public static $articles = [
        [
            "id" => 1,
            "titolo" => "Come imparare PHP",
            "autore" => "Mario Rossi",
            "contenuto" => "In questo articolo vedremo le basi per iniziare con PHP..."
        ],
        [
            "id" => 2,
            "titolo" => "Guida a HTML e CSS",
            "autore" => "Luigi Bianchi",
            "contenuto" => "HTML e CSS sono fondamentali per creare siti web moderni..."
        ],
        [
            "id" => 3,
            "titolo" => "Introduzione a JavaScript",
            "autore" => "Anna Verdi",
            "contenuto" => "JavaScript permette di rendere le pagine web interattive..."
        ]
    ];
    public function index()
    {
        return view('articles', ['articles' => self::$articles]);
    }

    public function show($id)
    {
        foreach (self::$articles as $article) {
            if ($id == $article['id']) {
                return view('detail', ['article' => $article]);
            }
        }

        abort(404);
    }
}
