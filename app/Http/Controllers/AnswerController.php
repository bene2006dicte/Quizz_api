<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Answer;

class AnswerController extends Controller
{
    public function index(){ return Answer::with('question')->get(); }
    public function store(Request $r){ $r->validate(['question_id'=>'required|exists:questions,id','text'=>'required','is_correct'=>'nullable|boolean']); return Answer::create($r->only('question_id','text','is_correct')); }
    public function show(Answer $answer){ return $answer; }
    public function update(Request $r, Answer $answer){ $answer->update($r->only('text','is_correct')); return $answer; }
    public function destroy(Answer $answer){ $answer->delete(); return response()->json(null,204); }
}

