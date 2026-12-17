<?php

namespace App\Http\Controllers;

use App\Events\AnswerSubmitted;
use App\Models\Question;
use App\Models\QuizSession;
use Illuminate\Http\Request;

class AnswerController extends Controller
{
    /**
     * Store the answer for a question
     */
    public function store(
        Request $request, 
        QuizSession $session, 
        Question $question)
    {
        if($session->status !== 'active') {
            return back()->with('error', 'This quiz is not active.');
        }

        $player = $session->players()->where('user_id', auth()->user()->id)->first();

        if(!$player) {
            return back()->with('error', 'You are not a player in this quiz.');
        }

        $questionBelongsToSession = $session->quiz->questions()
            ->where('id', $question->id)->exists();

        if(!$questionBelongsToSession) {
            return back()->with('error', 'This question does not belong to this quiz.');
        }

        if($session->current_question_id !== $question->id) {
            return back()->with('error', 'This question is not the current question.');
        }

        $request->validate([
            'option_id' => 'required|integer|exists:options,id'
        ]);

        $option = $question->options()->where('id', $request->option_id)
            ->first();

        if(!$option) {
            return back()->with('error', 'This option does not belong to this question.');
        }

        $alreadyAnswered = $player->answers()
            ->where('question_id', $question->id)
            ->exists();

        if($alreadyAnswered) {
            return back()->with('error', 'You have already answered this question.');
        }

        $player->answers()->create([
            'question_id' => $question->id,
            'option_id' => $option->id
        ]);

        $answeredPlayers = $session->players()
            ->whereHas('answers', function($query) use ($question) {
            $query->where('question_id', $question->id);
        })->count();

        //broadcast the event
        broadcast(new AnswerSubmitted($session, $answeredPlayers));

        return back()->with('success', 'Your answer has been submitted successfully.');
    }
}
