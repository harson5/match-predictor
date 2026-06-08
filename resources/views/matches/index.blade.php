@extends('layouts.app')

@section('title', 'Matches')

@section('header')
@include('partials.app-header', ['totalScore' => $totalScore])
@endsection

@section('content')
<div class="card">
    <h2 style="margin-top:0;">Scoring rules</h2>
    <ul class="muted" style="line-height:1.6;">
        <li>Correct winner: <strong>2 points</strong></li>
        <li>Correct opponent 1 score: <strong>1 point</strong></li>
        <li>Correct opponent 2 score: <strong>1 point</strong></li>
        <li>All three correct: <strong>5 points</strong> (bonus, not 4)</li>
        <li>Draw — exact score (e.g. 1–1): <strong>5 points</strong></li>
        <li>Draw — correct result, wrong score: <strong>2 points</strong></li>
    </ul>
</div>

<div class="card">
    <h2 style="margin-top:0;">Today's matches</h2>
    
    @if ($matches->isEmpty())
    <p class="muted" style="margin-top:1rem;">No matches scheduled for today.</p>
    @else
    @foreach ($matches as $match)
    <p class="muted">{{ $match->match_datetime->format('l, F j, Y') }}</p>
            @php
                $prediction = $userPredictions->get($match->id);
            @endphp
            <div class="match-card">
                <div class="match-card-header">
                    <span class="muted">Match #{{ $match->match_no }} · {{ $match->match_datetime->format('H:i') }}</span>
                    @if ($match->hasResults())
                        <span class="status-pill status-done">Final</span>
                    @elseif ($match->match_datetime->isPast())
                        <span class="status-pill status-wait">Awaiting results</span>
                    @else
                        <span class="status-pill status-open">Open</span>
                    @endif
                </div>

                <div class="match-teams">
                    <div class="team-block">
                        @if ($url = $match->flagUrl($match->opponent1_flag))
                            <img src="{{ $url }}" alt="{{ $match->opponent1 }} flag" class="team-flag">
                        @else
                            <div class="team-flag team-flag-placeholder">{{ strtoupper(substr($match->opponent1, 0, 1)) }}</div>
                        @endif
                        <span class="team-name">{{ $match->opponent1 }}</span>
                    </div>
                    <span class="vs">VS</span>
                    <div class="team-block">
                        @if ($url = $match->flagUrl($match->opponent2_flag))
                            <img src="{{ $url }}" alt="{{ $match->opponent2 }} flag" class="team-flag">
                        @else
                            <div class="team-flag team-flag-placeholder">{{ strtoupper(substr($match->opponent2, 0, 1)) }}</div>
                        @endif
                        <span class="team-name">{{ $match->opponent2 }}</span>
                    </div>
                </div>

                @if ($match->hasResults())
                    <p class="muted match-result-line">
                        Result: <strong>{{ $match->resultLabel() }}</strong>
                    </p>
                @endif

                @if ($prediction)
                    <div class="prediction-locked">
                        <p class="muted" style="margin:0 0 0.35rem;">Your prediction <span class="status-pill status-done">Locked</span></p>
                        <p style="margin:0;">
                            <strong>{{ \App\Models\MatchGame::resolveWinner($match->opponent1, $match->opponent2, $prediction->opponent1_score, $prediction->opponent2_score) }}</strong>,
                            {{ $prediction->opponent1_score }} – {{ $prediction->opponent2_score }}
                            @if ($prediction->points_earned > 0)
                                <span class="points-positive">(+{{ $prediction->points_earned }} pts)</span>
                            @endif
                        </p>
                        <p class="muted" style="margin:0.5rem 0 0;font-size:0.85rem;">Predictions cannot be changed once submitted.</p>
                    </div>
                @elseif ($match->isPredictionOpen())
                    @include('partials.prediction-form', ['match' => $match])
                @else
                    <p class="muted" style="margin:0;">Predictions closed.</p>
                @endif
            </div>
        @endforeach
    @endif
</div>
@endsection

@push('scripts')
<script>
(function () {
    const DRAW = @json(\App\Models\MatchGame::DRAW);

    function updatePredictionPreview(form) {
        const s1 = form.querySelector('.pred-score-1');
        const s2 = form.querySelector('.pred-score-2');
        const preview = form.querySelector('.winner-preview');
        const t1 = form.dataset.team1;
        const t2 = form.dataset.team2;

        if (!s1 || !s2 || !preview) return;

        const a = s1.value === '' ? null : parseInt(s1.value, 10);
        const b = s2.value === '' ? null : parseInt(s2.value, 10);

        if (a === null || b === null || Number.isNaN(a) || Number.isNaN(b)) {
            preview.textContent = '';
            return;
        }

        if (a === b) {
            preview.textContent = 'Your pick: ' + DRAW + ' (' + a + '–' + b + ')';
        } else if (a > b) {
            preview.textContent = 'Your pick: ' + t1 + ' (' + a + '–' + b + ')';
        } else {
            preview.textContent = 'Your pick: ' + t2 + ' (' + a + '–' + b + ')';
        }
    }

    document.querySelectorAll('.prediction-form').forEach(function (form) {
        form.querySelectorAll('.pred-score-1, .pred-score-2').forEach(function (input) {
            input.addEventListener('input', function () { updatePredictionPreview(form); });
        });
        updatePredictionPreview(form);
    });
})();
</script>
@endpush
