@extends('layouts.app')

@section('title', 'All Users Results')

@section('header')
@include('partials.app-header', ['totalScore' => $totalScore])
@endsection

@section('content')
<div class="card">
    <h2 style="margin-top:0;">Leaderboard</h2>
    <p class="muted">All users ranked by total points.</p>

    @if ($users->isEmpty())
        <p class="muted" style="margin-top:1rem;">No users found.</p>
    @else
        <table style="margin-top:1rem;">
            <thead>
                <tr>
                    <th>Rank</th>
                    <th>User</th>
                    <th>Total points</th>
                    <th>Predictions</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($users as $index => $user)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>
                            {{ $user->name }}
                            @if ($user->isAdmin())
                                <span class="admin-badge">Admin</span>
                            @endif
                        </td>
                        <td><strong class="points-positive">{{ $user->score }}</strong></td>
                        <td>{{ $user->predictions->count() }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</div>

@if(auth()->user()->role == '100')
<div class="card">
    <h2 style="margin-top:0;">All predictions by user</h2>
    <p class="muted">Every user's predicted winner, scores, and points earned per match.</p>

    @if ($users->every(fn ($u) => $u->predictions->isEmpty()))
        <p class="muted" style="margin-top:1rem;">No predictions submitted yet.</p>
    @else
        @foreach ($users as $user)
            @if ($user->predictions->isEmpty())
                @continue
            @endif
            <div class="user-result-block">
                <div class="user-result-header">
                    <h3 style="margin:0;">
                        {{ $user->name }}
                        @if ($user->isAdmin())
                            <span class="admin-badge">Admin</span>
                        @endif
                    </h3>
                    <span class="score-badge">Total: {{ $user->score }} pts</span>
                </div>

                <table>
                    <thead>
                        <tr>
                            <th>Match #</th>
                            <th>Date</th>
                            <th>Match</th>
                            <th>Predicted winner</th>
                            <th>Predicted score</th>
                            <th>Actual result</th>
                            <th>Points</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($user->predictions as $prediction)
                            @php $match = $prediction->matchGame; @endphp
                            <tr>
                                <td>{{ $match->match_no }}</td>
                                <td>{{ $match->match_datetime->format('M j, Y H:i') }}</td>
                                <td>{{ $match->opponent1 }} vs {{ $match->opponent2 }}</td>
                                <td>{{ $prediction->winner }}</td>
                                <td>{{ $prediction->opponent1_score }} – {{ $prediction->opponent2_score }}</td>
                                <td>
                                    @if ($match->hasResults())
                                        {{ $match->resultLabel() }}
                                    @else
                                        <span class="muted">Pending</span>
                                    @endif
                                </td>
                                <td>
                                    @if ($match->hasResults())
                                        @if ($prediction->points_earned > 0)
                                            <strong class="points-positive">+{{ $prediction->points_earned }}</strong>
                                        @else
                                            <span class="muted">0</span>
                                        @endif
                                    @else
                                        <span class="muted">—</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endforeach
    @endif
</div>
@endif
@endsection
