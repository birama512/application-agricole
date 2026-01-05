<?php

namespace App\Http\Controllers;

use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class VenteController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $ventes=DB::select('select v.*,var.nom_variete as variete,montant_vente(v.id_vente) as mv from vente v inner join stock s on s.id_stock=v.id_stock
        inner join recolte r on r.id_recolte=s.id_recolte inner join variete var on var.id_variete=r.id_variete order by v.date_vente desc');
        return view('ventes.index',compact('ventes')); 
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $varietes=DB::select('select * from variete');
        return view('ventes.create',compact('varietes'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        try{
            $validated = $request->validate([
            'date_vente' => 'required|date',
            'quantite_vendue_kg' =>'required',
        ]);
        $id_stock=DB::selectOne('select s.id_stock from stock s
        inner join recolte r on r.id_recolte=s.id_recolte where r.id_variete=?',[$request->id_variete]);
        if (!$id_stock) {
        return back()->withErrors([
            'id_variete' => 'Aucun stock disponible pour cette variété'
        ]);
    }
            DB::insert("insert into vente(date_vente,quantite_vendue_kg,id_stock) values(?,?,?)",[$validated['date_vente'],$validated['quantite_vendue_kg'],$id_stock->id_stock]);
            return redirect()->route('ventes.index')->with('success','Vente enregistré avec succes');
        }catch(QueryException $e){
            if(str_contains($e->getMessage(),'ORA-20100')){
                return redirect()->route('ventes.index')->with('echec','Vente annulée: stock insuffisant');
            }
        }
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
        DB::delete("delete from vente where id_vente = ?",[$id]);
        return redirect()->route('ventes.index')->with('success',"Vente annulé avec succés");
    }
}
