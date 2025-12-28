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
        $produits=DB::select("select id_produit,nom_produit,description_produit,stock_par_produit(id_produit) as s from produit");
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
            $validated = $request->validate([
            'nom_produit' => 'required|max:50',
            'description_produit' => ''
        ]);
            DB::insert("insert into produit(nom_produit,description_produit) values(?,?)",[$validated['nom_produit'],$validated['description_produit']]);
            return redirect()->route('produits.index')->with('success','Produit ajoute avec succes');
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
        $produit=DB::selectOne('select * from produit where id_produit=?',[$id]);
        return view('produits.edit',compact('produit'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
         $validated = $request->validate([
            'nom_produit' => 'required|max:50',
            'description_produit' => ''
        ]);
        DB::update('update produit set nom_produit=?, description_produit=? where id_produit=?',[$validated['nom_produit'],$validated['description_produit'],$id]);
        return redirect()->route('produits.index')
         ->with('success', 'Produit modifiée avec succès !');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        DB::delete("delete from produit where id_produit = ?",[$id]);
        return redirect()->route('produits.index')->with('success',"produit supprimé avec succés");
    }
    
    public function voir_varietes($id_produit){
        $varietes=DB::select('select id_variete,nom_variete,caracteristique,id_produit,stock_par_variete(id_variete) as st from variete where id_produit=?',[$id_produit]);
        $produit=DB::selectOne('select * from produit where id_produit=?',[$id_produit]);
        return view('varietes.index',compact('varietes','produit'));
    }
}
