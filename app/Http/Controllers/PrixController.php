<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
class PrixController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $prix=DB::select('select p.*,v.nom_variete as nom_variete from prix_marche p inner join variete v on v.id_variete=p.id_variete order by p.date_application desc');
        return view('prix.index',compact('prix'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
         $varietes=DB::select('select * from variete');
        return view('prix.create',compact('varietes'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'prix_kg' => 'required',
            'date_application' => 'required|date',
            'nom_marche' =>'required|max:50',
        ]);
            DB::insert("insert into prix_marche(prix_kg,date_application,nom_marche,id_variete) values(?,?,?,?)",[$validated['prix_kg'],$validated['date_application'],$validated['nom_marche'],$request->id_variete]);
            return redirect()->route('prix.index')->with('success','Prix ajoute avec succes');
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
        $prix=DB::selectOne('select p.*,v.nom_variete as variete from prix_marche p inner join variete v on v.id_variete=p.id_variete where id_prix=?',[$id]);
        return view('prix.edit',compact('prix'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $validated = $request->validate([
            'prix_kg' => 'required',
            'date_application' => 'required|date',
            'nom_marche' =>'required|max:50',
        ]);
        DB::update('update prix_marche set prix_kg=?, date_application=?,nom_marche=? where id_prix=?',[$validated['prix_kg'],$validated['date_application'],$validated['nom_marche'],$id]);
        return redirect()->route('prix.index')
         ->with('success', 'Prix modifiée avec succès !');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        DB::delete("delete from prix_marche where id_prix =?",[$id]);
        return redirect()->route('prix.index')->with('success',"prix supprimé avec succés");
    }
}
