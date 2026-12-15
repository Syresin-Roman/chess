<?php

namespace App\Services;

use App\Models\Tournament;

/**
 * Турнирная таблица: очки (победа 1, ничья 0.5, бай 1),
 * дополнительный показатель — коэффициент Бухгольца (сумма очков соперников).
 */
class StandingsService
{
    public function table(Tournament $tournament): array
    {
        $rows = [];
        foreach ($tournament->players()->get() as $p) {
            $rows[$p->id] = [
                'player' => $p, 'points' => 0.0, 'games' => 0,
                'wins' => 0, 'opponents' => [], 'buchholz' => 0.0,
            ];
        }

        foreach ($tournament->games()->whereNotNull('result')->get() as $g) {
            $w = $g->white_id;
            $b = $g->black_id;
            if (! isset($rows[$w])) {
                continue;
            }
            if ($g->result === 'bye' || ! $b) {
                $rows[$w]['points'] += 1;
                continue;
            }
            if (! isset($rows[$b])) {
                continue;
            }
            $rows[$w]['games']++;
            $rows[$b]['games']++;
            $rows[$w]['opponents'][] = $b;
            $rows[$b]['opponents'][] = $w;
            if ($g->result === '1-0') {
                $rows[$w]['points'] += 1;
                $rows[$w]['wins']++;
            } elseif ($g->result === '0-1') {
                $rows[$b]['points'] += 1;
                $rows[$b]['wins']++;
            } else {
                $rows[$w]['points'] += 0.5;
                $rows[$b]['points'] += 0.5;
            }
        }

        $points = array_map(fn ($r) => $r['points'], $rows);
        foreach ($rows as $id => $r) {
            $sum = 0.0;
            foreach ($r['opponents'] as $o) {
                $sum += $points[$o];
            }
            $rows[$id]['buchholz'] = $sum;
        }

        $rows = array_values($rows);
        usort($rows, function ($a, $b) {
            return [$b['points'], $b['buchholz'], $b['wins'], $b['player']->rating]
               <=> [$a['points'], $a['buchholz'], $a['wins'], $a['player']->rating];
        });

        foreach ($rows as $i => $r) {
            $rows[$i]['place'] = $i + 1;
        }
        return $rows;
    }
}
