<?php

namespace App\Http\Controllers;

use App\Models\Tournament;

/** Заявка игрока на участие в турнире. */
class RegistrationController extends Controller
{
    public function store(Tournament $tournament)
    {
        $player = auth()->user()->player;
        if (! $player) {
            return back()->with('error', 'Для подачи заявки нужна анкета игрока.');
        }
        if ($tournament->status !== 'registration' || $tournament->current_round > 0) {
            return back()->with('error', 'Регистрация на этот турнир закрыта.');
        }
        $tournament->players()->syncWithoutDetaching([$player->id]);
        return back()->with('ok', 'Заявка подана. Вы в списке участников.');
    }

    public function destroy(Tournament $tournament)
    {
        $player = auth()->user()->player;
        if ($player && $tournament->status === 'registration' && $tournament->current_round === 0) {
            $tournament->players()->detach($player->id);
            return back()->with('ok', 'Заявка отозвана.');
        }
        return back()->with('error', 'Отозвать заявку уже нельзя.');
    }
}
