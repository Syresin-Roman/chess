<?php

namespace App\Http\Controllers;

use App\Models\Game;
use App\Models\Player;
use Illuminate\Http\Request;

class PlayerController extends Controller
{
    public function index(Request $request)
    {
        $query = Player::query()->orderByDesc('rating');
        if ($request->filled('q')) {
            $q = '%'.$request->input('q').'%';
            $query->where(fn ($w) => $w->where('last_name', 'like', $q)->orWhere('first_name', 'like', $q)->orWhere('city', 'like', $q));
        }
        return view('players.index', ['players' => $query->paginate(15)->withQueryString()]);
    }

    public function show(Player $player)
    {
        $games = Game::with(['white', 'black', 'tournament'])
            ->where(fn ($q) => $q->where('white_id', $player->id)->orWhere('black_id', $player->id))
            ->orderByDesc('tournament_id')->orderBy('round')->get();

        return view('players.show', [
            'player' => $player,
            'tournaments' => $player->tournaments()->orderByDesc('start_date')->get(),
            'games' => $games,
        ]);
    }
}
