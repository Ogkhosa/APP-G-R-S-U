<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class CoursController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Cours;

class CoursController extends Controller {
    public function index() {
        return Cours::with('matiere')->get();
    }

    public function store(Request $r) {
        $data = $r->validate([
            'nom'=>'required',
            'code'=>'nullable|string',
            'matiere_id'=>'required|exists:matieres,id',
        ]);
        return Cours::create($data);
    }

    public function show($id) {
        return Cours::with('matiere')->findOrFail($id);
    }

    public function update(Request $r, $id) {
        $c = Cours::findOrFail($id);
        $c->update($r->all());
        return $c;
    }

    public function destroy($id) {
        Cours::findOrFail($id)->delete();
        return response()->json(['message'=>'Supprimé']);
    }
}

