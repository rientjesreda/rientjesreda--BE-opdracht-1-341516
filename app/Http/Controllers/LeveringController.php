<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

class LeveringController extends Controller
{
    public function show($productId)
    {
        // Haal levering info op via de stored procedure
        $leveringen = DB::select('CALL sp_GetLeveringInfoById(?)', [$productId]);

        // Haal productinformatie op
        $product = DB::table('Product')->where('Id', $productId)->first();

        // Controleer voorraad
        if ($product && $product->AantalAanwezig == 0) {
            // Verwachte levering uit procedure
            $volgendeLevering = null;
            if (!empty($leveringen)) {
                $volgendeLevering = $leveringen[0]->VolgendeLevering ?? null;
            }

            return view('magazijn.geenvoorraad', [
                'product' => $product,
                'volgendeLevering' => $volgendeLevering
            ]);
        }

        // Normale situatie
        return view('magazijn.show', [
            'leveringen' => $leveringen,
            'product' => $product
        ]);
    }
}
