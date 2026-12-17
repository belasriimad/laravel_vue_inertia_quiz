<?php

namespace App\Http\Controllers;

use App\Models\Quiz;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;

class QuizController extends Controller
{
    /**
     * Display the home page
     *
     * @return void
     */
    public function index()
    {
        $user = auth()->user();
        $quizzes = Quiz::with([
            'session' => function($query) use ($user) {
                $query->withCount('players')
                    ->withExists([
                        'players as has_joined' => function($query) use ($user) {
                            $query->where('user_id', $user->id);
                        }
                    ]);
            }
        ])->get();

        $allQuizzes = $quizzes->map(function($quiz) {
            $session = $quiz->session;

            return [
                'id' => $quiz->id,
                'title' => $quiz->title,
                'isHost' => $quiz->host_id === auth()->user()->id,
                'session' => $session ? [
                    'id' => $session->id,
                    'code' => $session->code,
                    'status' => $session->status,
                    'playerCount' => $session->players_count,
                    'hasJoined' => (bool) $session->has_joined,
                ] : null
            ];
        });

        return Inertia::render('Home', [
            'quizzes' => $allQuizzes
        ]);  
    }

    /**
     * Display the create question form
     */
    public function create()
    {
        return Inertia::render('Quizzes/Create');
    }

    /**
     * Store a quiz
     */
    public function store(Request $request)
    {
        // [
        //     'questions' => [
        //         [
        //             'text' => 'what is 2+2 ?',
        //             'options' => [
        //                 'text' => '4',
        //                 'is_correct' => '0'
        //             ]
        //         ],
        //     ]
        // ]
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'questions' => 'required|array',
            'questions.*.text' => 'required|string|max:255',
            'questions.*.options' => 'required|array|min:2',
            'questions.*.options.*.text' => 'required|string',
            'questions.*.options.*.is_correct' => 'required|boolean',
        ], 
        [
            'questions.*.text.required' => 'Please enter the question text.',
            'questions.*.options.*.text.required' => 'Please enter the option text.',
        ]);

        DB::transaction(function () use ($validated) {
            $quiz = Quiz::create([
                'title' => $validated['title'],
                'host_id' => auth()->user()->id
            ]);

            foreach ($validated['questions'] as $index => $questionData) {
                $question = $quiz->questions()->create([
                    'text' => $questionData['text'],
                    'order' => $index += 1,
                ]);
                $question->options()->createMany($questionData['options']);
            }
        });

        return redirect()->route('quizzes.create')->with('success', 'Quiz created successfully!');
    }
}
