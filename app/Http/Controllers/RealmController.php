<?php

namespace App\Http\Controllers;

use App\Models\Realm;
use Illuminate\Http\Request;

class RealmController extends Controller
{
    public function index()
    {
        return response()->json(Realm::all());
    }

    public function store(Request $request)
    {
        return response()->json(
            Realm::create($request->all()),
            201
        );
    }

    public function show($id)
    {
        return response()->json(
            Realm::with(['region', 'heroes', 'artifacts'])->findOrFail($id)
        );
    }

    public function update(Request $request, $id)
    {
        $realm = Realm::findOrFail($id);
        $realm->update($request->all());
        return response()->json($realm);
    }

    public function destroy($id)
    {
        Realm::destroy($id);
        return response()->json(null, 204);
    }

    public function heroes($id)
    {
        return response()->json(
            Realm::findOrFail($id)->heroes
        );
    }
}
