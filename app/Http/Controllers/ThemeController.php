<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Theme;

class ThemeController extends Controller
{
    public function index()
    {
        return Theme::with('questions')->get();
    }
    public function store(Request $r)
    {
        $r->validate(['title' => 'required', 'phase_id' => 'required|exists:phases,id']);
        return Theme::create($r->only('title', 'phase_id'));
    }
    public function show(Theme $theme)
    {
        return $theme->load('questions.answers');
    }
    public function update(Request $r, $id)
    {
         $theme = Theme::find($id)->update($r->only('title','phase_id'));
        return $theme;
    }

    public function destroy($id)
    {
         Theme::find($id)->delete();

        return response()->json(null, 204);
    }
}
