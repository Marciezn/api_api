<?php

namespace App\Http\Controllers;

use Laravel\Lumen\Routing\Controller as BaseController;
use Illuminate\Http\Request;

class LingkaranController extends BaseController
{
    public function hitung(Request $request)
    {
        $this->validate($request, [
            'jari' => 'required|numeric'
        ]);

        $r = $request->jari;
        $luas = 3.14 * $r * $r;

        return response()->json([
            'status' => 'success',
            'jari_jari' => $r,
            'luas_lingkaran' => $luas
        ]);
    }
}
