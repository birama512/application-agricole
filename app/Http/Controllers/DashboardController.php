<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $r1=DB::select('select p.nom_produit,stock_par_produit(p.id_produit) as stock from produit p');
        $noms_produits = collect($r1)->pluck('nom_produit');
        $stocks = collect($r1)->pluck('stock')->map(fn($v) => (int) $v);

        $r2=DB::select("select TO_char(date_recolte,'MONTH') as mois,sum(quantite_recolte_kg) as quantite from 
        recolte group by mois order by min(date_recolte)");
        $noms_mois=collect($r2)->pluck('mois');
        $quantites=collect($r2)->pluck('quantite')->map(fn($v) => (int) $v);

        $r3=DB::select("select TO_char(date_vente,'MONTH') as m,sum(montant_vente(id_vente)) as montant from 
        vente group by m order by min(date_vente)");
        $noms_ms=collect($r3)->pluck('m');
        $montants=collect($r3)->pluck('montant')->map(fn($v) => (int) $v);

        $r4=DB::select("select TO_char(date_perte,'MONTH') as m,sum(montant_perte(id_perte)) as montant from 
        perte group by m order by min(date_perte)");
        $noms=collect($r4)->pluck('m');
        $pertes=collect($r4)->pluck('montant')->map(fn($v) => (int) $v);
        return view('dashboard',compact('stocks','noms_produits','noms_mois','quantites','noms_ms','montants','noms','pertes'));
    }
}
