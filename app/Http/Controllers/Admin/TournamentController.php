<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Game;
use App\Models\Player;
use App\Models\Tournament;
use App\Services\PairingService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use RuntimeException;

class TournamentController extends Controller
{
    private function rules(): array
    {
        return [
            'title' => 'required|string|max:150',
            'city' => 'required|string|max:80',
            'venue' => 'required|string|max:150',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'rounds_count' => 'required|integer|between:1,15',
            'time_control' => 'required|string|max:40',
            'system' => ['required', Rule::in(array_keys(Tournament::SYSTEMS))],
            'status' => ['required', Rule::in(array_keys(Tournament::STATUSES))],
            'description' => 'nullable|string|max:3000',
        ];
    }

    public function index()
    {
        return view('admin.tournaments.index', [
            'tournaments' => Tournament::withCount('players')->orderByDesc('start_date')->get(),
        ]);
    }

    public function create()
    {
        return view('admin.tournaments.form', ['tournament' => new Tournament(['rounds_count' => 5, 'time_control' => '15+10', 'system' => 'swiss', 'status' => 'planned'])]);
    }

    public function store(Request $request)
    {
        $tournament = Tournament::create($request->validate($this->rules()));
        return redirect()->route('admin.tournaments.edit', $tournament)->with('ok', 'Турнир создан.');
    }

    public function edit(Tournament $tournament)
    {
        $tournament->load('players');
        $free = Player::whereNotIn('id', $tournament->players->pluck('id'))->orderBy('last_name')->get();
        return view('admin.tournaments.form', compact('tournament', 'free'));
    }

    public function update(Request $request, Tournament $tournament)
    {
        $data = $request->validate($this->rules());

        // после первой жеребьёвки часть настроек менять нельзя
        if ($tournament->current_round > 0) {
            $errors = [];
            if ($data['system'] !== $tournament->system) {
                $errors['system'] = 'Нельзя менять систему после начала турнира.';
            }
            if (! in_array($data['status'], ['ongoing', 'finished'], true)) {
                $errors['status'] = 'Начатый турнир может быть только «Проходит» или «Завершён».';
            }
            if ($data['rounds_count'] < $tournament->current_round) {
                $errors['rounds_count'] = 'Количество туров не может быть меньше уже проведённых.';
            }
            if ($errors) {
                throw ValidationException::withMessages($errors);
            }
        }

        $tournament->update($data);
        return back()->with('ok', 'Изменения сохранены.');
    }

    public function destroy(Tournament $tournament)
    {
        $tournament->delete();
        return redirect()->route('admin.tournaments.index')->with('ok', 'Турнир удалён.');
    }

    public function addParticipant(Request $request, Tournament $tournament)
    {
        $data = $request->validate(['player_id' => 'required|exists:players,id']);
        if ($tournament->current_round > 0) {
            return back()->with('error', 'Турнир уже начался, состав менять нельзя.');
        }
        $tournament->players()->syncWithoutDetaching([$data['player_id']]);
        return back()->with('ok', 'Участник добавлен.');
    }

    public function removeParticipant(Tournament $tournament, Player $player)
    {
        if ($tournament->current_round > 0) {
            return back()->with('error', 'Турнир уже начался, состав менять нельзя.');
        }
        $tournament->players()->detach($player->id);
        return back()->with('ok', 'Участник исключён из списка.');
    }

    /** Жеребьёвка следующего тура. */
    public function nextRound(Tournament $tournament, PairingService $pairing)
    {
        if ($tournament->status === 'finished') {
            return back()->with('error', 'Турнир уже завершён.');
        }
        try {
            $round = $pairing->generateNextRound($tournament);
        } catch (RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        }
        return redirect()->route('admin.tournaments.round', [$tournament, $round])->with('ok', "Жеребьёвка {$round}-го тура выполнена.");
    }

    /** Отмена последнего тура: его партии и результаты удаляются. */
    public function cancelRound(Tournament $tournament)
    {
        $round = $tournament->current_round;
        if ($round < 1) {
            return back()->with('error', 'Отменять нечего: туры ещё не проводились.');
        }
        DB::transaction(function () use ($tournament, $round) {
            $tournament->games()->where('round', $round)->delete();
            $tournament->update([
                'current_round' => $round - 1,
                'status' => $round > 1 ? 'ongoing' : 'planned',
            ]);
        });
        return redirect()->route('admin.tournaments.edit', $tournament)->with('ok', "Тур {$round} отменён.");
    }

    public function round(Tournament $tournament, int $round)
    {
        $games = $tournament->games()->where('round', $round)->with(['white', 'black'])->get();
        return view('admin.tournaments.round', compact('tournament', 'round', 'games'));
    }

    /** Ввод результата партии. После последней партии последнего тура турнир завершается. */
    public function setResult(Request $request, Game $game)
    {
        if ($game->result === 'bye' || ! $game->black_id) {
            return back()->with('error', 'Результат бая изменить нельзя.');
        }
        $data = $request->validate(['result' => ['required', Rule::in(array_keys(Game::RESULTS))]]);
        $game->update($data);

        $t = $game->tournament;
        if ($t->current_round >= $t->rounds_count && ! $t->games()->whereNull('result')->exists()) {
            $t->update(['status' => 'finished']);
        }
        return back()->with('ok', 'Результат сохранён.');
    }
}
