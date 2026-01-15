<?php

namespace App\Http\Controllers;

use App\Models\Artifact;
use Illuminate\Http\Request;

class ArtifactController extends Controller
{
    public function index()
    {
        return response()->json(
            Artifact::with('realm')->get()
        );
    }

    public function store(Request $request)
    {
        $artifact = Artifact::create($request->only([
            'name',
            'type',
            'origin_realm_id',
            'power_level',
            'description'
        ]));

        // 👉 CLAVE PARA LA COLECCIÓN DEL PROFESOR
        if ($request->has('hero_ids')) {
            $artifact->heroes()->sync($request->hero_ids);
        }

        return response()->json($artifact, 201);
    }

    public function show($id)
    {
        $artifact = Artifact::with(['realm', 'heroes'])->findOrFail($id);

        // 👉 FORMATO EXACTO QUE ESPERA POSTMAN
        return response()->json([
            'id' => $artifact->id,
            'name' => $artifact->name,
            'type' => $artifact->type,
            'power_level' => $artifact->power_level,
            'description' => $artifact->description,
            'origin_realm' => $artifact->realm,
            'heroes' => $artifact->heroes,
        ]);
    }

    public function update(Request $request, $id)
    {
        $artifact = Artifact::findOrFail($id);
        $artifact->update($request->only([
            'name',
            'type',
            'origin_realm_id',
            'power_level',
            'description'
        ]));

        return response()->json($artifact);
    }

    public function destroy($id)
    {
        Artifact::destroy($id);
        return response()->json(null, 204);
    }

    public function heroes($id)
    {
        return response()->json(
            Artifact::findOrFail($id)->heroes
        );
    }

    public function top()
    {
        return response()->json(
            Artifact::where('power_level', '>', 90)->get()
        );
    }
}
