<?php

namespace App\Http\Controllers;

use App\Models\produk;
use App\Models\kategori;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class ProdukController extends Controller
{
    // Menampilkan daftar produk
    public function index()
    {
        $produk = produk::with(['ratings.user'])->where('id_seller', auth('seller')->user()->id)
                        ->latest()
                        ->paginate(10);
        
        // Pastikan file view ada di: resources/views/seller/seller-produk/produk.blade.php
        return view('seller.seller-produk.produk', compact('produk'));
    }

    // Menampilkan form tambah produk
    public function create()
    {
        $kategori = kategori::all()->unique('nama_kategori');
        return view('seller.seller-produk.seller-form-new-produk', compact('kategori'));
    }

    // Pencarian Produk
    public function SearchProduk(Request $request)
    {
        $search = $request->search;
        $sellerId = auth('seller')->user()->id;

        $produk = produk::with(['ratings.user'])->where('id_seller', $sellerId);

        if ($search) {
            $produk = $produk->where('nama_produk', 'like', "%$search%");
        }

        $produk = $produk->paginate(10)->appends(request()->query());

        return view('seller.seller-produk.produk', compact('produk'));
    }

    // Simpan Produk Baru
    public function simpan(Request $request)
    {
        $request->validate([
            'nama_produk' => 'required',
            'id_kategori' => 'required',
            'deskripsi'   => 'required',
            'harga'       => 'required|numeric',
            'stok'        => 'required|numeric',
            'foto_produk' => 'image|mimes:jpg,jpeg,png|max:2048', 
        ]);

        DB::beginTransaction();
        try {
            $produk = new produk();
            $produk->id_seller = auth('seller')->user()->id;
            $produk->nama_produk = $request->nama_produk;
            $produk->id_kategori = $request->id_kategori;
            $produk->deskripsi = $request->deskripsi;
            $produk->harga = $request->harga;
            $produk->stok = $request->stok;

            if ($request->hasFile('foto_produk')) {
                $file = $request->file('foto_produk');
                $filename = time() . '_' . $file->getClientOriginalName();
                $file->move(public_path('images/foto_produk'), $filename);
                $produk->foto_produk = '/images/foto_produk/' . $filename;
            }

            $produk->save();
            DB::commit();
            return redirect()->route('produk.index')->with('success', 'Produk berhasil ditambahkan.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->withInput()->withErrors(['error' => $e->getMessage()]);
        }
    }

    // Edit Produk
    public function edit($id)
    {
        $produk = produk::findOrFail($id);
        $kategori = kategori::all()->unique('nama_kategori');
        return view('seller.seller-produk.seller-edit-produk', compact('produk', 'kategori'));
    }

    // Update Produk
    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_produk' => 'required',
            'id_kategori' => 'required',
            'deskripsi'   => 'required',
            'harga'       => 'required|numeric',
            'status'      => 'required|in:available,unavailable',
            'foto_produk' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $produk = produk::findOrFail($id);
        
        DB::beginTransaction();
        try {
            $produk->nama_produk = $request->nama_produk;
            $produk->id_kategori = $request->id_kategori;
            $produk->deskripsi = $request->deskripsi;
            $produk->harga = $request->harga;
            
            if ($request->status == 'unavailable') {
                $produk->stok = 0;
                $produk->status = 'unavailable';
            } else {
                $produk->stok = $request->stok;
                $produk->status = 'available';
            }

            if ($request->hasFile('foto_produk')) {
                if ($produk->foto_produk && file_exists(public_path($produk->foto_produk))) {
                    unlink(public_path($produk->foto_produk));
                }
                $file = $request->file('foto_produk');
                $filename = time() . '_' . $file->getClientOriginalName();
                $file->move(public_path('images/foto_produk/'), $filename);
                $produk->foto_produk = '/images/foto_produk/' . $filename;
            }
            $produk->save();
            DB::commit();
            return redirect()->route('produk.index')->with('success', 'Produk berhasil diupdate.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->withInput()->withErrors(['error' => $e->getMessage()]);
        }
    }

    // Hapus Produk
    public function destroy($id)
    {
        $produk = produk::findOrFail($id);
        if ($produk->foto_produk && file_exists(public_path($produk->foto_produk))) {
            unlink(public_path($produk->foto_produk));
        }
        $produk->delete();
        return redirect()->route('produk.index')->with('success', 'Produk berhasil dihapus.');
    }
}