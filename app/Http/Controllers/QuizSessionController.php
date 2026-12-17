<?php

namespace App\Http\Controllers;

use App\Events\AnswerRevealed;
use App\Events\GameFinished;
use App\Events\GameStarted;
use App\Events\NextQuestion;
use App\Events\QuizHosted;
use App\Models\Quiz;
use App\Models\QuizSession;
use Illuminate\Http\Request;
use Inertia\Inertia;

class QuizSessionController extends Controller
{
    /**
     * Host the quiz
     */
    public function host(Quiz $quiz)
    {
        if($quiz->host_id !== auth()->user()->id) {
            abort(403);
        }
        
        if($quiz->session) {
            return back()->with('session', 'This quiz has already been hosted.');
        }

        $session = $quiz->session()->create([
            'status' => 'lobby'
        ]);

        //broadcast the event 
        broadcast(new QuizHosted($session));

        return redirect('/')->with('success', 'You have hosted the quiz successfully.');
    }

    /**
     * Start the quiz
     */
    public function start(QuizSession $session)
    {
        if($session->quiz->host_id !== auth()->user()->id) {
            abort(403);
        }
        
        if($session->status !== 'lobby') {
            return back()->with('error', 'This quiz can not be started.');
        }

        $firstQuestion = $session->quiz->questions()
            ->orderBy('order')
            ->first();

        if(!$firstQuestion) {
            return back()->with('error', 'This quiz does not have any questions.');
        }

        $session->update([
            'status' => 'active',
            'current_question_id' => $firstQuestion->id
        ]);

        //broadcast the event
        broadcast(new GameStarted($session));

        return redirect('/')->with('success', 'You have started the quiz successfully.');
    }

    /**
     * Control the quiz
     */
    public function control(QuizSession $session)
    {
        if($session->quiz->host_id !== auth()->user()->id) {
            abort(403);
        }
        
        $session->load([
            'quiz',
            'players.user',
            'players.answers' => function($query) use ($session) {
                $query->where('question_id', $session->current_question_id);
            },
            'currentQuestion.options'
        ]);
        
        $leaderboard = $this->getLeaderboard($session);

        return Inertia::render('QuizSessions/Control', [
            'session' => $session,
            'leaderboard' => $leaderboard
        ]);
    }


    /**
     * Reveal the answer for the current question
     */
    public function reveal(QuizSession $session)
    {
        if($session->quiz->host_id !== auth()->user()->id) {
            abort(403);
        }

        if($session->status !== 'active') {
            return back()->with('error', 'This quiz is not active.');
        }

        $question = $session->currentQuestion;

        if(!$question) {
            return back()->with('error', 'There is no current question.');
        }

        $correctOption = $question->options()->where('is_correct', true)
            ->first();
        
        if(!$correctOption) {
            return back()->with('error', 'This question does not have a correct option.');
        }

        $session->update([
            'revealed_option_id' => $correctOption->id
        ]);

        $session->load('players');

        foreach($session->players as $player) {
            $correctAnswers = $player->answers()
                ->whereHas('option', function($query) {
                    $query->where('is_correct', true);
                })
                ->count();

            $player->update([
                'score' => $correctAnswers * 100
            ]);
        }

        //broadcast the event
        broadcast(new AnswerRevealed($session, $correctOption->id));

        $leaderboard = $this->getLeaderboard($session);

        return back()->with([
            'success' => 'You have revealed the answer successfully.',
            'leaderboard' => $leaderboard,
        ]);
    }

    /**
     * Move to the next question
     */
    public function nextQuestion(QuizSession $session)
    {
        if($session->quiz->host_id !== auth()->user()->id) {
            abort(403);
        }

        if($session->status !== 'active') {
            return back()->with('error', 'This quiz is not active.');
        }

        $currentQuestion = $session->currentQuestion;

        if(!$currentQuestion) {
            return back()->with('error', 'There is no current question.');
        }

        $nextQuestion = $session->quiz->questions()
            ->where('order', '>', $currentQuestion->order)
            ->orderBy('order')
            ->first();

        if(!$nextQuestion) {
            $session->update([
                'status' => 'finished',
                'current_question_id' => null,
                'revealed_option_id' => null
            ]);

            // broadcast the event
            broadcast(new GameFinished($session));

            return back()->with('success', 'The quiz has finished.');
        }

        $session->update([
            'current_question_id' => $nextQuestion->id,
            'revealed_option_id' => null
        ]);

        // broadcast the event
        broadcast(new NextQuestion($session));

        return back()->with('success', 'You have moved to the next question.');
    }

    private function getLeaderboard(QuizSession $session)
    {
        return $session->players()
            ->with('user')
            ->orderByDesc('score')
            ->get()
            ->map(function($player) {
                return [
                    'name' => $player->user->name,
                    'score' => $player->score
                ];
            })
            ->values();
    }
}
