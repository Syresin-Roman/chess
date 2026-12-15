<?php

namespace App\Http\Controllers;

use App\Models\Tournament;
use App\Services\StandingsService;
use Illuminate\Http\Request;

class TournamentController extends Controller
{
    public function index(Request $request)
    {
        $query = Tournament::query()->withCount('players')->orderByDesc('start_date');
        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }
        if ($request->filled('q')) {
            $query->where('title', 'like', '%'.$request->input('q').'%');
        }
        return view('tournaments.index', ['tournaments' => $query->paginate(9)->withQueryString()]);
    }

    public function show(Tournament $tournament, StandingsService $standings)
    {
        $tournament->load('players');
        $rounds = $tournament->games()->with(['white', 'black'])->get()->groupBy('round');
        $player = auth()->user()?->player;
        return view('tournaments.show', [
            'tournament' => $tournament,
            'table' => $standings->table($tournament),
            'rounds' => $rounds,
            'isRegistered' => $player ? $tournament->players->contains($player->id) : false,
        ]);
    }
}
