<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Annonce;

class AnnonceController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return Annonce::all();
    }


    public function show(Annonce $annonce)
    {
        return $annonce;
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'titre' => 'required',
            'description' => 'required',
            'prix' => 'required|integer',
            'type' => 'required|in:location,vente',
        ]);
        return Annonce::create($validated);
    }



    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Annonce $annonce)
    {
        $validated = $request->validate([
            'titre' => 'required',
            'description' => 'required',
            'prix' => 'required|integer',
            'type' => 'required|in:location,vente',
        ]);
        $annonce->update($validated);
        return $annonce;
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Annonce $annonce)
    {
        $annonce->delete();
        return response()->noContent();
    }
}
