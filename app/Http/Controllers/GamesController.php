<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;

class GamesController extends Controller
{
    public function index()
    {
        $randomNumber = rand(1, 10);
        return Inertia::render('Games/Index', [
            'correctNumber' => $randomNumber,
        ]);
    }
}
