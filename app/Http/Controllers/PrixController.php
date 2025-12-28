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
        $prix=DB::select('select * from prix_marche');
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
