<?php

namespace App\Http\Controllers;

use App\Events\PlayerJoined;
use App\Models\Player;
use App\Models\QuizSession;
use Illuminate\Http\Request;
use Inertia\Inertia;

class PlayerController extends Controller
{
    /**
     * Show the join quiz form
     */
    public function create()
    {
        return Inertia::render('Players/Join');
    }

    /**
     * Join the quiz
     *
     * @param Request $request
     * @return void
     */
    public function store(Request $request)
    {
        $request->validate([
            'code' => 'required|string|size:6'
        ]);

        $code = strtoupper($request->code);

        $session = QuizSession::where('code', $code)->first();

        if(!$session) {
            return back()->with('error', 'No quiz found with this code.');
        }

        if($session->status !== 'lobby') {
            return back()->with('error', 'This quiz is no longer accepting players.');
        }

        if($session->quiz->host_id === auth()->user()->id) {
            return back()->with('error', 'This host can not join their quiz.');
        }

        $alreadyJoined = $session->players()->where('user_id', auth()->user()->id)
                        ->exists();

        if($alreadyJoined) {
            return back()->with('error', 'You have already joined this quiz.');
        }

        $session->players()->create([
            'user_id' => auth()->user()->id
        ]);

        $session->loadCount('players');

        // broadcast the event 
        broadcast(new PlayerJoined($session));
        
        return redirect('/')->with('success', 'You have joined the quiz successfully.');
    }

    /**
     * Play the quiz
     */
    public function play(QuizSession $session)
    {
        $player = Player::where('user_id', auth()->user()->id)
            ->where('quiz_session_id', $session->id)
            ->with('user')
            ->first(); 

        if(!$player) {
            abort(403);     
        }

        $session->load([
            'quiz',
            'currentQuestion' => function($query) {
                $query->select('id', 'quiz_id', 'text', 'order');
            },
            'currentQuestion.options' => function($query) {
                $query->select('id', 'question_id', 'text');
            },
        ]);

        $answer = null;

        if($session->currentQuestion) {
            $answer = $player->answers()
                ->where('question_id', $session->currentQuestion->id)
                ->first();
        }

        return Inertia::render('Players/Play', [
            'session' => $session,
            'player' => $player,
            'answer' => $answer
        ]);
    }
}
