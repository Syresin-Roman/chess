<?php

namespace Tests\Unit;

use App\Services\PairingService;
use PHPUnit\Framework\TestCase;

class PairingServiceTest extends TestCase
{
    public function test_round_robin_every_pair_meets_exactly_once(): void
    {
        $ids = [1, 2, 3, 4, 5, 6];
        $service = new PairingService();
        $seen = [];
        for ($round = 1; $round <= 5; $round++) {
            foreach ($service->roundRobinPairs($ids, $round) as [$w, $b]) {
                $key = min($w, $b).'-'.max($w, $b);
                $seen[$key] = ($seen[$key] ?? 0) + 1;
            }
        }
        $this->assertCount(15, $seen);
        $this->assertSame(1, max($seen));
    }

    public function test_round_robin_odd_number_gives_bye(): void
    {
        $pairs = (new PairingService())->roundRobinPairs([1, 2, 3, 4, 5], 1);
        $byes = array_filter($pairs, fn ($p) => $p[1] === null);
        $this->assertCount(1, $byes);
    }

    public function test_round_robin_colors_are_balanced(): void
    {
        foreach (range(3, 12) as $n) {
            $balance = array_fill(1, $n, 0);
            $rounds = $n % 2 === 0 ? $n - 1 : $n;
            for ($round = 1; $round <= $rounds; $round++) {
                foreach ((new PairingService())->roundRobinPairs(range(1, $n), $round) as [$w, $b]) {
                    if ($b !== null) {
                        $balance[$w]++;
                        $balance[$b]--;
                    }
                }
            }
            $this->assertLessThanOrEqual(1, max(array_map('abs', $balance)), "участников: {$n}");
        }
    }
}
