<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ArtifactHeroController extends Controller
{
    public function store(Request $request)
    {
        DB::table('artifact_hero')->insert([
            'artifact_id' => $request->artifact_id,
            'hero_id' => $request->hero_id,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return response()->json(['message' => 'Artifact assigned to hero'], 201);
    }

    public function destroy(Request $request)
    {
        DB::table('artifact_hero')
            ->where('artifact_id', $request->artifact_id)
            ->where('hero_id', $request->hero_id)
            ->delete();

        return response()->json(['message' => 'Artifact removed from hero'], 200);
    }
}
