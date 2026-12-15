<?php

namespace App\Http\Controllers;

use App\Models\Player;
use App\Models\Tournament;

class HomeController extends Controller
{
    public function index()
    {
        return view('home', [
            'current' => Tournament::whereIn('status', ['registration', 'ongoing'])->orderBy('start_date')->get(),
            'finished' => Tournament::where('status', 'finished')->orderByDesc('end_date')->limit(3)->get(),
            'top' => Player::orderByDesc('rating')->limit(5)->get(),
        ]);
    }
}
