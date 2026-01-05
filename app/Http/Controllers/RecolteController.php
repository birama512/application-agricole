<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RecolteController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $recoltes=DB::select('select r.id_recolte,r.quantite_recolte_kg,r.date_recolte,r.id_variete,v.nom_variete as variete,stock_par_recolte(r.id_recolte) as q from recolte r inner join variete v on r.id_variete=v.id_variete order by r.date_recolte desc');
        return view('recoltes.index',compact('recoltes'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $varietes=DB::select('select * from variete');
        return view('recoltes.create',compact('varietes'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'quantite_recolte_kg' => 'required',
            'date_recolte' => 'required|date',
        ]);
            DB::insert("insert into recolte(quantite_recolte_kg,date_recolte,id_variete) values(?,?,?)",[$validated['quantite_recolte_kg'],$validated['date_recolte'],$request->id_variete]);
            return redirect()->route('recoltes.index')->with('success','Récolte enregistrer avec succes');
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
