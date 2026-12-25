<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Event;
use App\Models\Team;
use App\Models\Matchday;
use App\Models\Referee;
use App\Models\LeagueStanding;
use App\Http\Resources\EventResource;
use App\Http\Resources\StandingResource;
use Exception;

class EventController extends Controller
{
    public function index()
    {
        $events = Event::with(['localTeam', 'visitorTeam', 'comments.images'])->get();

        return EventResource::collection($events)->additional(['meta' => 'Events mostrats correctament']);
    }

    public function show(Request $request, string $name)
    {
        $team = Team::where('name', $name)->firstOrFail();

        $query = Event::with(['localTeam', 'visitorTeam', 'comments.images'])
            ->where('team_id_home', $team->id);

        if (! $request->has('local')) {
            $query->orWhere('team_id_away', $team->id);
        }

        return EventResource::collection($query->get())->additional(['meta' => 'Events mostrats correctament']);
    }

    public function store(Request $request)
    {
        try {
            $events = DB::transaction(function () use ($request) {
                $matchday = Matchday::firstOrCreate(['day_of_reference' => $request->reference]);
                $created = [];

                foreach ($request->events as $data) {
                    $localTeam   = Team::where('name', $data['team_name_home'])->firstOrFail();
                    $visitorTeam = Team::where('name', $data['team_name_away'])->firstOrFail();
                    $referee     = Referee::where('shirt_number', $data['referee'])->firstOrFail();

                    $event = Event::create([
                        'matchday_id'  => $matchday->id,
                        'day'          => $data['day'],
                        'hour'         => $data['hour'],
                        'goals_home'   => $data['goals_home'],
                        'goals_away'   => $data['goals_away'],
                        'team_id_home' => $localTeam->id,
                        'team_id_away' => $visitorTeam->id,
                    ]);

                    $event->players()->attach(
                        $localTeam->players->pluck('id')->merge($visitorTeam->players->pluck('id'))
                    );
                    $event->referees()->attach($referee->id);

                    $created[] = $event->load(['localTeam', 'visitorTeam']);
                }

                return $created;
            });

            return EventResource::collection($events)->additional(['meta' => 'Jornada inserida correctament']);
        } catch (Exception $e) {
            return response()->json([
                'message'       => 'S\'ha produït un error al tractar les dades',
                'error_details' => $e->getMessage(),
            ], 200);
        }
    }

    public function standings()
    {
        LeagueStanding::query()->delete();

        foreach (Team::all() as $team) {
            LeagueStanding::create(['team_id' => $team->id]);
        }

        foreach (Event::all() as $event) {
            $local   = LeagueStanding::where('team_id', $event->team_id_home)->first();
            $visitor = LeagueStanding::where('team_id', $event->team_id_away)->first();

            $local->goalsScored    += $event->goals_home;
            $local->goalsAgainst   += $event->goals_away;
            $visitor->goalsScored  += $event->goals_away;
            $visitor->goalsAgainst += $event->goals_home;

            if ($event->goals_home > $event->goals_away) {
                $local->points += 3;
            } elseif ($event->goals_home < $event->goals_away) {
                $visitor->points += 3;
            } else {
                $local->points += 1;
                $visitor->points += 1;
            }

            $local->save();
            $visitor->save();
        }

        $standings = LeagueStanding::with('team')
            ->orderByDesc('points')
            ->orderByRaw('(goalsScored - goalsAgainst) DESC')
            ->orderByDesc('goalsScored')
            ->get();

        return StandingResource::collection($standings)->additional(['meta' => 'Classificació mostrada correctament']);
    }
}
