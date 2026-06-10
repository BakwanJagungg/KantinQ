<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order; 

class PesananController extends Controller
{
    public function cekPesananBaru()
    {
        if (!auth('seller')->check()) {
            return response()->json(['ada_pesanan_baru' => false]);
        }

        $sellerId = auth('seller')->user()->id;

        $adaPesanan = Order::where('id_seller', $sellerId)
                        ->whereIn('status', ['baru', 'lunas']) 
                        ->where('created_at', '>=', now()->subSeconds(10))
                        ->exists();

        return response()->json(['ada_pesanan_baru' => $adaPesanan]);
    }
}