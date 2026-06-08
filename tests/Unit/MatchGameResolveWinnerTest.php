<?php

namespace Tests\Unit;

use App\Models\MatchGame;
use PHPUnit\Framework\TestCase;

class MatchGameResolveWinnerTest extends TestCase
{
    public function test_canada_1_italy_2_winner_is_italy(): void
    {
        $winner = MatchGame::resolveWinner('Canada', 'Italy', 1, 2);

        $this->assertSame('Italy', $winner);
    }

    public function test_canada_2_italy_1_winner_is_canada(): void
    {
        $winner = MatchGame::resolveWinner('Canada', 'Italy', 2, 1);

        $this->assertSame('Canada', $winner);
    }
}
