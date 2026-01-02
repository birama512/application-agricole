<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class VarieteController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $produits=DB::select('select * from produit');
        return view('varietes.create',compact('produits'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nom_variete' => 'required|max:50',
            'caracteristique' => 'required',
        ]);
            DB::insert("insert into variete(nom_variete,caracteristique,id_produit) values(?,?,?)",[$validated['nom_variete'],$validated['caracteristique'],$request->id_produit]);
            return redirect()->route('liste_varietes',$request->id_produit)->with('success','Variete ajoute avec succes');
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
        $variete=DB::selectOne('select * from variete where id_variete=?',[$id]);
        return view('varietes.edit',compact('variete'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $validated = $request->validate([
            'nom_variete' => 'required|max:50',
            'caracteristique' => 'required'
        ]);
        $idproduit=DB::selectOne('select * from produit p inner join variete v on p.id_produit=v.id_produit');
        DB::update('update variete set nom_variete=?, caracteristique=? where id_variete=?',[$validated['nom_variete'],$validated['caracteristique'],$id]);
        return redirect()->route('liste_varietes',$idproduit->id_produit)->with('success', 'Variete modifiée avec succès !');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        DB::delete('delete from variete where id_variete=?',[$id]);
        return redirect()->back()->with('succes','varieté supprimé avec succes');
    }
}
