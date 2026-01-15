<?php

namespace App\Http\Controllers;

use App\Models\Region;
use Illuminate\Http\Request;

class RegionController extends Controller
{
    public function index()
    {
        return response()->json(Region::all());
    }

    public function store(Request $request)
    {
        return response()->json(
            Region::create($request->all()),
            201
        );
    }

    public function show($id)
    {
        return response()->json(Region::findOrFail($id));
    }

    public function update(Request $request, $id)
    {
        $region = Region::findOrFail($id);
        $region->update($request->all());
        return response()->json($region);
    }

    public function destroy($id)
    {
        Region::destroy($id);
        return response()->json(null, 204);
    }

    public function creatures($id)
    {
        return response()->json(
            Region::findOrFail($id)->creatures
        );
    }
}
