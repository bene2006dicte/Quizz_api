<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Answer;
use App\Models\UserAnswer;
use Illuminate\Support\Facades\DB;


class QuizController extends Controller
{

public function answerByText(Request $request)
{
    $request->validate([
        'user_id' => 'required|exists:users,id',
        'question_id' => 'required|exists:questions,id',
        'answer_text' => 'required|string',
    ]);

    // Vérifier si cette réponse existe pour la question donnée
    $answer = DB::table('answers')
        ->where('question_id', $request->question_id)
        ->where('text', $request->answer_text)
        ->first();

    if (!$answer) {
        return response()->json(['message' => 'Réponse non valide pour cette question'], 404);
    }

    // Vérifier si la réponse est correcte
    $correct = $answer->is_correct == 1;
    $points = 0;

    if ($correct) {
        $question = DB::table('questions')->where('id', $request->question_id)->first();
        $points = $question->points;

        // Ajouter les points à l’utilisateur
        DB::table('users')->where('id', $request->user_id)->increment('points', $points);
    }

    return response()->json([
        'question_id' => $request->question_id,
        'answer_text' => $request->answer_text,
        'correct' => $correct,
        'points_gained' => $points
    ]);
}





    public function submit(Request $r) {
        $r->validate([
            'user_id'=>'required|exists:users,id',
            'answers'=>'required|array'
        ]);

        $user = User::find($r->user_id);
        $earned = 0;
        $saved = [];

        foreach ($r->answers as $item) {
            if (!isset($item['question_id']) || !isset($item['answer_id'])) continue;

            $questionId = $item['question_id'];
            $answerId = $item['answer_id'];

            // si déjà répondu -> skip
            $exists = UserAnswer::where('user_id',$user->id)->where('question_id',$questionId)->exists();
            if ($exists) continue;

            $answer = Answer::find($answerId);
            if (!$answer || $answer->question_id != $questionId) continue;

            UserAnswer::create([
                'user_id'=>$user->id,
                'question_id'=>$questionId,
                'answer_id'=>$answerId
            ]);

            if ($answer->is_correct) {
                $earned += $answer->question->points;
            }
            $saved[] = ['question_id'=>$questionId,'answer_id'=>$answerId,'correct'=> (bool)$answer->is_correct];
        }

        if ($earned > 0) {
            $user->increment('points',$earned);
            $user->refresh();
        }

        return response()->json([
            'earned' => $earned,
            'user_points' => $user->points,
            'saved_answers' => $saved
        ]);
    }
}

