<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\User;
use App\Models\UserAnswer;

class UserController extends Controller
{
    public function stats($id) {
        $user = User::find($id);
        if (!$user) return response()->json(['message'=>'Utilisateur non trouvé'],404);

        $byPhase = DB::table('user_answers')
            ->join('questions','user_answers.question_id','=','questions.id')
            ->join('themes','questions.theme_id','=','themes.id')
            ->join('phases','themes.phase_id','=','phases.id')
            ->where('user_answers.user_id',$id)
            ->select('phases.id','phases.title', DB::raw('SUM(questions.points) as points'))
            ->groupBy('phases.id','phases.title')
            ->get();

        $total = DB::table('user_answers')
            ->join('questions','user_answers.question_id','=','questions.id')
            ->where('user_answers.user_id',$id)
            ->sum('questions.points');

        return response()->json([
            'user'=> $user,
            'by_phase' => $byPhase,
            'total' => (int)$total
        ]);
    }

    // Liste des questions déjà répondues (utile pour l'app)
    public function answered($id) {
        $answered = UserAnswer::where('user_id',$id)->pluck('question_id')->toArray();
        return response()->json(['answered_question_ids'=>$answered]);
    }

    // Réinitialiser l'utilisateur (supprime réponses et remet points à zéro)
    public function reset($id) {
        $user = User::find($id);
        if (!$user) return response()->json(['message'=>'Utilisateur non trouvé'],404);
        $user->userAnswers()->delete();
        $user->points = 0;
        $user->save();
        return response()->json(['message'=>'Réinitialisé','user'=>$user]);
    }
}

