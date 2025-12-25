<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProduitController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $produits=DB::select("select * from produit");
        return view('produits.index',compact('produits'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('produits.create');
    }

    /**
     * Store a newly created resource in storage.
     */
   public function store(Request $request)
{
    $request->validate([
        'nom_produit' => 'required|string|max:255',
        'description_produit' => 'required|string',
    ]);

    DB::insert(
        "insert into produit(nom_produit, description_produit) values (?, ?)",
        [$request->nom_produit, $request->description_produit]
    );

    return redirect()->route('produits.index')
                     ->with('success', 'Produit ajouté avec succès');
}

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    { 
        $produit = DB::selectOne("select * from produit where id = ?", [$id]);
        return view('produits.show', compact('produit'));
    }


    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $produit = DB::selectOne("select * from produit where id = ?", [$id]);
        return view('produits.edit', compact('produit'));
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
