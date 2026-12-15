<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Game;
use App\Models\Player;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PlayerController extends Controller
{
    private function rules(): array
    {
        return [
            'last_name' => 'required|string|max:60',
            'first_name' => 'required|string|max:60',
            'patronymic' => 'nullable|string|max:60',
            'birth_date' => 'required|date|before:today',
            'city' => 'required|string|max:80',
            'rating' => 'required|integer|between:0,3000',
            'rank' => ['required', Rule::in(Player::RANKS)],
        ];
    }

    public function index()
    {
        return view('admin.players.index', ['players' => Player::orderBy('last_name')->get()]);
    }

    public function create()
    {
        return view('admin.players.form', ['player' => new Player(['rating' => 1200, 'rank' => 'б/р'])]);
    }

    public function store(Request $request)
    {
        Player::create($request->validate($this->rules()));
        return redirect()->route('admin.players.index')->with('ok', 'Игрок добавлен.');
    }

    public function edit(Player $player)
    {
        return view('admin.players.form', compact('player'));
    }

    public function update(Request $request, Player $player)
    {
        $player->update($request->validate($this->rules()));
        return redirect()->route('admin.players.index')->with('ok', 'Данные игрока обновлены.');
    }

    public function destroy(Player $player)
    {
        $hasGames = Game::where('white_id', $player->id)->orWhere('black_id', $player->id)->exists();
        if ($hasGames) {
            return back()->with('error', 'У игрока есть партии: удаление исказило бы турнирные таблицы.');
        }
        $player->delete();
        return back()->with('ok', 'Игрок удалён.');
    }
}
