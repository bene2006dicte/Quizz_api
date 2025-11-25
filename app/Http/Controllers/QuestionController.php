<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Question;

class QuestionController extends Controller
{
    public function index(){ return Question::with('answers','theme')->get(); }
    public function store(Request $r){ $r->validate(['text'=>'required','theme_id'=>'required|exists:themes,id','points'=>'required|integer']); return Question::create($r->only('text','theme_id','points')); }
    public function show(Question $question){ return $question->load('answers'); }
    public function update(Request $r, Question $question){ $question->update($r->only('text','points')); return $question; }
    public function destroy(Question $question){ $question->delete(); return response()->json(null,204); }
}

