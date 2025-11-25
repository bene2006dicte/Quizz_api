<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Phase;

class PhaseController extends Controller
{
    public function index()
    {
        return Phase::with('themes')->get();
    }
    public function store(Request $r)
    {
        $r->validate(['title' => 'required']);
        return Phase::create($r->only('title', 'level'));
    }
    public function show(Phase $phase)
    {
        return $phase->load('themes');
    }
    public function update(Request $r, $id)
    {
     $phase=   Phase::find($id)->update($r->only('title', 'level'));
        return $phase;
    }
    public function destroy($id)
    {
             Phase::find($id)->delete();

        return response()->json(null, 204);
    }
}
