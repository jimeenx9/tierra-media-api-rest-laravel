<?php

namespace App\Http\Controllers;

use App\Models\Hero;
use Illuminate\Http\Request;

class HeroController extends Controller
{
    public function index()
    {
        return response()->json(
            Hero::with('realm')->get()
        );
    }

    public function store(Request $request)
    {
        $hero = Hero::create($request->only([
            'name',
            'race',
            'rank',
            'realm_id',
            'alive'
        ]));

        return response()->json($hero, 201);
    }

    public function show($id)
    {
        return response()->json(
            Hero::with(['realm', 'artifacts'])->findOrFail($id)
        );
    }

    public function update(Request $request, $id)
    {
        $hero = Hero::findOrFail($id);
        $hero->update($request->only([
            'name',
            'race',
            'rank',
            'realm_id',
            'alive'
        ]));

        return response()->json($hero);
    }

    public function destroy($id)
    {
        Hero::destroy($id);
        return response()->json(null, 204);
    }

    public function artifacts($id)
    {
        return response()->json(
            Hero::findOrFail($id)->artifacts
        );
    }

    // 👉 ENDPOINT OPCIONAL QUE TESTEA POSTMAN
    public function alive()
    {
        return response()->json(
            Hero::where('alive', true)->get()
        );
    }
}
