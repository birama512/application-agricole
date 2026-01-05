<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PerteController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $pertes=DB::select('select p.*,var.nom_variete as variete,montant_perte(p.id_perte) as mont_perte from perte p inner join stock s on s.id_stock=p.id_stock
        inner join recolte r on r.id_recolte=s.id_recolte inner join variete var on var.id_variete=r.id_variete order by p.date_perte desc');
        return view('pertes.index',compact('pertes'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $varietes=DB::select('select * from variete');
        return view('pertes.create',compact('varietes'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'date_perte' => 'required|date',
            'quantite_perdue_kg' =>'required',
            'cause' =>'required|max:255'
        ]);
        $id_stock=DB::selectOne('select s.id_stock from stock s
        inner join recolte r on r.id_recolte=s.id_recolte where r.id_variete=?',[$request->id_variete]);
        if (!$id_stock) {
        return back()->withErrors([
            'id_variete' => 'Aucun stock disponible pour cette variété'
        ]);
    }
            DB::insert("insert into perte(quantite_perdue_kg,date_perte,cause,id_stock) values(?,?,?,?)",[$validated['quantite_perdue_kg'],$validated['date_perte'],$validated['cause'],$id_stock->id_stock]);
            return redirect()->route('pertes.index')->with('success','Perte enregistré avec succes');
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
