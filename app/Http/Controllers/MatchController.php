<?php

namespace App\Http\Controllers;

use App\Models\MatchGame;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MatchController extends Controller
{
    public function index(Request $request): View
    {
        $matches = MatchGame::query()
            ->whereDate('match_datetime', today())
            ->orderBy('results_locked')
            ->orderBy('match_datetime')
            ->get();

        $userPredictions = $request->user()
            ->predictions()
            ->whereIn('match_game_id', $matches->pluck('id'))
            ->get()
            ->keyBy('match_game_id');

        return view('matches.index', [
            'matches' => $matches,
            'userPredictions' => $userPredictions,
            'totalScore' => $request->user()->score,
            'todayLabel' => today()->format('l, F j, Y'),
        ]);
    }
}
