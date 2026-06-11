<?php

namespace App\Http\Controllers;

use App\Models\produk;
use App\Models\Kategori;

class LandingController extends Controller
{
    public function index()
    {
        // Ambil beberapa produk untuk ditampilkan di beranda (misal 6 produk terbaru)
        $products = produk::with(['seller', 'kategori', 'ratings'])
            ->withAvg('ratings', 'rating')
            ->latest()
            ->take(6)
            ->get();
            
        $categories = Kategori::all()->unique('nama_kategori');

        return view('customer.customer-landing.landing', compact('products', 'categories'));
    }

    public function menu()
    {
        // Ambil produk beserta relasi seller dan kategori
        $query = produk::with(['seller', 'kategori', 'ratings']);

        // Kalau user memilih kategori
        if (request()->filled('kategori')) {
            $query->where('id_kategori', request('kategori'));
        }

        // Kalau user melakukan pencarian
        if (request()->filled('search')) {
            $query->where('nama_produk', 'like', '%' . request('search') . '%');
        }

        // Ambil data produk
        $products = $query->withAvg('ratings', 'rating')
            ->latest()
            ->paginate(12)
            ->appends(request()->query());

        // Ambil semua kategori untuk dropdown (hilangkan duplikat nama_kategori)
        $categories = Kategori::all()->unique('nama_kategori');

        return view('customer.customer-menu.menu', compact('products', 'categories'));
    }
}