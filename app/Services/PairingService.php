<?php

namespace App\Services;

use App\Models\Game;
use App\Models\Tournament;
use RuntimeException;

/**
 * Жеребьёвка туров: швейцарская (упрощённая) и круговая (алгоритм Бергера).
 */
class PairingService
{
    /** Создаёт партии следующего тура и возвращает его номер. */
    public function generateNextRound(Tournament $t): int
    {
        $ids = $t->players()->orderBy('players.id')->pluck('players.id')->all();
        if (count($ids) < 2) {
            throw new RuntimeException('Для жеребьёвки нужно минимум два участника.');
        }
        if ($t->games()->whereNull('result')->exists()) {
            throw new RuntimeException('Сначала внесите результаты всех партий текущего тура.');
        }

        if ($t->system === 'round_robin') {
            $t->rounds_count = count($ids) % 2 === 0 ? count($ids) - 1 : count($ids);
        }
        $round = $t->current_round + 1;
        if ($round > $t->rounds_count) {
            throw new RuntimeException('Все туры уже сыграны.');
        }

        $pairs = $t->system === 'round_robin'
            ? $this->roundRobinPairs($ids, $round)
            : $this->swissPairs($t, $ids, $round);

        $board = 1;
        foreach ($pairs as [$white, $black]) {
            Game::create([
                'tournament_id' => $t->id,
                'round' => $round,
                'board' => $board++,
                'white_id' => $white,
                'black_id' => $black,
                'result' => $black === null ? 'bye' : null,
            ]);
        }

        $t->current_round = $round;
        $t->status = 'ongoing';
        $t->save();

        return $round;
    }

    /** Круговая система: метод вращения (круги Бергера). Возвращает пары [белые, чёрные|null]. */
    public function roundRobinPairs(array $ids, int $round): array
    {
        $list = array_values($ids);
        if (count($list) % 2 === 1) {
            // «пустой» соперник (бай) занимает неподвижное место — так цвета делятся поровну
            array_unshift($list, null);
        }
        $n = count($list);
        $fixed = $list[0];
        $rest = array_slice($list, 1);
        $k = count($rest);
        $shift = ($round - 1) % $k;
        if ($shift > 0) {
            $rest = array_merge(array_slice($rest, $k - $shift), array_slice($rest, 0, $k - $shift));
        }
        $arr = array_merge([$fixed], $rest);

        $pairs = [];
        for ($i = 0; $i < $n / 2; $i++) {
            $a = $arr[$i];
            $b = $arr[$n - 1 - $i];
            if ($a === null || $b === null) {
                $pairs[] = [$a ?? $b, null];
                continue;
            }
            // пара с неподвижным участником чередует цвета по турам, остальные — по номеру доски:
            // каждый игрок, проходя по кругу, получает белые и чёрные поочерёдно
            $aIsWhite = $i === 0 ? $round % 2 === 1 : $i % 2 === 0;
            $pairs[] = $aIsWhite ? [$a, $b] : [$b, $a];
        }
        return $this->sortBoards($pairs);
    }

    /** Швейцарская система: 1-й тур — половины, далее по очкам, повторные встречи только когда без них нельзя. */
    private function swissPairs(Tournament $t, array $ids, int $round): array
    {
        $played = [];
        $hadBye = [];
        $balance = [];   // белые минус чёрные
        $lastWhite = []; // играл ли белыми последнюю партию
        foreach ($t->games()->get() as $g) {
            if ($g->result === 'bye' || ! $g->black_id) {
                $hadBye[$g->white_id] = true;
                continue;
            }
            $played[$g->white_id][$g->black_id] = true;
            $played[$g->black_id][$g->white_id] = true;
            $balance[$g->white_id] = ($balance[$g->white_id] ?? 0) + 1;
            $balance[$g->black_id] = ($balance[$g->black_id] ?? 0) - 1;
            $lastWhite[$g->white_id] = true;
            $lastWhite[$g->black_id] = false;
        }

        // порядок: по очкам, Бухгольцу, рейтингу (для 1-го тура — по рейтингу)
        $order = array_map(fn ($r) => $r['player']->id, app(StandingsService::class)->table($t));
        $order = array_values(array_intersect($order, $ids));

        // кандидаты на бай: снизу таблицы, сначала те, у кого бая ещё не было
        $byes = [null];
        if (count($order) % 2 === 1) {
            $bottom = array_reverse($order);
            $byes = array_values(array_filter($bottom, fn ($id) => empty($hadBye[$id]))) ?: $bottom;
        }

        if ($round === 1) {
            $byeId = $byes[0];
            $order = array_values(array_filter($order, fn ($id) => $id !== $byeId));
            $half = intdiv(count($order), 2);
            $pairs = $byeId === null ? [] : [[$byeId, null]];
            for ($i = 0; $i < $half; $i++) {
                $pairs[] = $i % 2 === 0 ? [$order[$i], $order[$i + $half]] : [$order[$i + $half], $order[$i]];
            }
            return $this->sortBoards($pairs);
        }

        // сначала ищем пары без повторов и без перекоса цветов, затем только без повторов
        foreach ([true, false] as $strictColors) {
            foreach ($byes as $byeId) {
                $free = array_values(array_filter($order, fn ($id) => $id !== $byeId));
                $steps = 20000; // ограничение перебора
                $matched = $this->match($free, $played, $balance, 0, $strictColors, $steps);
                if ($matched !== null) {
                    return $this->assignColors($matched, $byeId, $balance, $lastWhite);
                }
            }
        }

        // повторы неизбежны: берём вариант с наименьшим их числом
        $byeId = $byes[0];
        $free = array_values(array_filter($order, fn ($id) => $id !== $byeId));
        for ($repeats = 1; $repeats <= intdiv(count($free), 2); $repeats++) {
            $steps = 20000;
            $matched = $this->match($free, $played, $balance, $repeats, false, $steps);
            if ($matched !== null) {
                return $this->assignColors($matched, $byeId, $balance, $lastWhite);
            }
        }

        // перебор не уложился в лимит: соседи по таблице
        return $this->assignColors(array_chunk($free, 2), $byeId, $balance, $lastWhite);
    }

    /**
     * Подбор пар с возвратом: первый свободный игрок получает ближайшего по таблице соперника,
     * а если остальных после этого не развести по парам, пробуется следующий.
     */
    private function match(array $free, array $played, array $balance, int $repeats, bool $strictColors, int &$steps): ?array
    {
        if ($free === []) {
            return [];
        }
        $a = array_shift($free);
        foreach ($free as $i => $b) {
            if (--$steps < 0) {
                return null;
            }
            $isRepeat = ! empty($played[$a][$b]);
            if ($isRepeat && $repeats === 0) {
                continue;
            }
            $x = $balance[$a] ?? 0;
            $y = $balance[$b] ?? 0;
            if ($strictColors && abs($x) >= 2 && abs($y) >= 2 && $x * $y > 0) {
                continue; // обоим нужен один и тот же цвет
            }
            $rest = $free;
            unset($rest[$i]);
            $tail = $this->match(array_values($rest), $played, $balance, $repeats - (int) $isRepeat, $strictColors, $steps);
            if ($tail !== null) {
                return [[$a, $b], ...$tail];
            }
        }
        return null;
    }

    /** Белые получает тот, кто реже ими играл; при равенстве — тот, кто в прошлый раз играл чёрными. */
    private function assignColors(array $matched, ?int $byeId, array $balance, array $lastWhite): array
    {
        $pairs = $byeId === null ? [] : [[$byeId, null]];
        foreach ($matched as [$a, $b]) {
            $x = $balance[$a] ?? 0;
            $y = $balance[$b] ?? 0;
            $aIsWhite = $x !== $y ? $x < $y : ! ($lastWhite[$a] ?? false);
            $pairs[] = $aIsWhite ? [$a, $b] : [$b, $a];
        }
        return $this->sortBoards($pairs);
    }

    /** Бай-партия уходит на последнюю доску. */
    private function sortBoards(array $pairs): array
    {
        usort($pairs, fn ($x, $y) => ($x[1] === null) <=> ($y[1] === null));
        return $pairs;
    }
}
