<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $ca=DB::selectOne('select sum(montant_vente(id_vente)) as total from vente');
        $perte=DB::selectOne('select sum(montant_perte(id_perte)) as per from perte');
        $stockglobal=DB::selectOne('select sum(stock_par_produit(id_produit)) as s from produit');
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
        return view('dashboard',compact('stocks','noms_produits','noms_mois','quantites','noms_ms','montants','noms','pertes','ca','perte','stockglobal'));
    }

    public function filtre(Request $request){
        $ca=DB::selectOne('select nvl(sum(montant_vente(id_vente)),0) as total from vente where date_vente between ? and ?',[$request->du,$request->au]);
        $perte=DB::selectOne('select nvl(sum(montant_perte(id_perte)),0) as per from perte where date_perte between ? and ?',[$request->du,$request->au]);
        $r2=DB::select("select TO_char(date_recolte,'MONTH') as mois,sum(quantite_recolte_kg) as quantite from 
        recolte where date_recolte between ? and ? group by mois order by min(date_recolte)",[$request->du,$request->au]);
        $noms_mois=collect($r2)->pluck('mois');
        $quantites=collect($r2)->pluck('quantite')->map(fn($v) => (int) $v);

        $r3=DB::select("select TO_char(date_vente,'MONTH') as m,sum(montant_vente(id_vente)) as montant from 
        vente where date_vente between ? and ? group by m order by min(date_vente)",[$request->du,$request->au]);
        $noms_ms=collect($r3)->pluck('m');
        $montants=collect($r3)->pluck('montant')->map(fn($v) => (int) $v);

        $r4=DB::select("select TO_char(date_perte,'MONTH') as m,sum(montant_perte(id_perte)) as montant from 
        perte where date_perte between ? and ? group by m order by min(date_perte)",[$request->du,$request->au]);
        $noms=collect($r4)->pluck('m');
        $pertes=collect($r4)->pluck('montant')->map(fn($v) => (int) $v);
        return view('filtre',compact('noms_mois','quantites','noms_ms','montants','noms','pertes','ca','perte'));
    }
}
