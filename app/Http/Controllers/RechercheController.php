<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RechercheController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $rech = $request->rech;

        $produits = DB::select(
            "SELECT * FROM produit
             WHERE LOWER(nom_produit) LIKE LOWER(?)",
            ['%' . $rech . '%']);
        $varietes=DB::select(
            "SELECT * FROM variete
             WHERE LOWER(nom_variete) LIKE LOWER(?)",
            ['%' . $rech . '%']);

        return view('recherche.index', compact('produits','varietes', 'rech'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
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
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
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
}
