<?php

namespace App\Http\Controllers;

use App\Models\Creature;
use Illuminate\Http\Request;

class CreatureController extends Controller
{
    public function index()
    {
        return response()->json(Creature::all());
    }

    public function store(Request $request)
    {
        return response()->json(
            Creature::create($request->all()),
            201
        );
    }

    public function show($id)
    {
        return response()->json(
            Creature::with('region')->findOrFail($id)
        );
    }

    public function update(Request $request, $id)
    {
        $creature = Creature::findOrFail($id);
        $creature->update($request->all());
        return response()->json($creature);
    }

    public function destroy($id)
    {
        Creature::destroy($id);
        return response()->json(null, 204);
    }

    public function dangerous(Request $request)
    {
        $level = $request->query('level', 8);

        return response()->json(
            Creature::where('threat_level', '>=', $level)->get()
        );
    }
}
