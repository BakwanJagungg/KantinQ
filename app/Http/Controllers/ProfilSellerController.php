<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\ProfilSeller;
use App\Models\AkunSellerModel;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

class ProfilSellerController extends Controller {

    /**
     * READ: Menampilkan halaman profil utama seller
     */
    public function index() {
        $user = Auth::guard('seller')->user(); 
        
        $profile = ProfilSeller::where('id', $user->id)->first();

        return view('seller.seller-profile.index', compact('user', 'profile')); 
    }

    /**
     * READ (Edit Mode): Menampilkan form untuk mengubah data profil
     */
    public function edit() {
        $user = Auth::guard('seller')->user();
        if (!$user) {
            return redirect('/seller-login')->with('error', 'Sesi habis, silakan login kembali.');
        }
        
        $profile = ProfilSeller::where('id', $user->id)->first();

        return view('seller.seller-profile.edit', compact('user', 'profile'));
    }

    /**
     * CREATE / UPDATE (Upsert): Membuat baru atau memperbarui data profil yang ada
     */
    public function updateProfil(Request $request) {
        $seller = Auth::guard('seller')->user();
        
        $request->validate([
            'nama_toko'      => 'required|string|max:255',
            'nomor_hp'       => 'required|numeric', 
            'deskripsi_toko' => 'required|string',
            'foto_profil'    => 'nullable|image|mimes:jpg,jpeg,png|max:2048', 
        ], [
            'nomor_hp.numeric'  => 'Nomor WhatsApp wajib berupa angka saja!',
            'foto_profil.max'   => 'Foto melebihi batas maksimal (Maks. 2MB)!',
            'foto_profil.image' => 'File harus berupa gambar (JPG, JPEG, PNG).',
        ]);

        DB::beginTransaction();
        try {
            $akun = AkunSellerModel::findOrFail($seller->id);
            $akun->nama_toko = $request->nama_toko;
            $akun->nomor_hp = $request->nomor_hp; 
            $akun->deskripsi_toko = $request->deskripsi_toko;

            $profile = ProfilSeller::where('id', $seller->id)->first();
            $fotoPath = $profile ? $profile->foto_profil : $akun->foto_profil;

            
            if ($request->hasFile('foto_profil')) {
                
                if ($fotoPath && File::exists(public_path($fotoPath))) {
                    File::delete(public_path($fotoPath));
                }
                
                $file = $request->file('foto_profil');
                $filename = time() . '_' . str_replace(' ', '_', $file->getClientOriginalName());
                
                
                $file->move(public_path('images/profil'), $filename);
                $fotoPath = 'images/profil/' . $filename;
                
                $akun->foto_profil = $fotoPath;
            }

            $akun->save();

            ProfilSeller::updateOrCreate(
                ['id' => $seller->id], 
                [
                    'nama_toko'      => $request->nama_toko,
                    'deskripsi_toko' => $request->deskripsi_toko,
                    'nomor_hp'       => $request->nomor_hp,
                    'foto_profil'    => $fotoPath,
                ]
            );

            DB::commit();
            return redirect()->route('profil-seller.index')->with('success', 'Profil toko berhasil diperbarui!');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->withInput()->with('error', 'Gagal memperbarui profil: ' . $e->getMessage());
        }
    }

    public function destroy() {
        $seller = Auth::guard('seller')->user();
        
        DB::beginTransaction();
        try {
            $profile = ProfilSeller::where('id', $seller->id)->first();
            
            if ($profile) {
                if ($profile->foto_profil && File::exists(public_path($profile->foto_profil))) {
                    File::delete(public_path($profile->foto_profil));
                }
                
                $profile->delete();
            }
            
            DB::commit();
            return redirect()->route('profil-seller.index')->with('success', 'Profil toko berhasil dihapus/dibersihkan!');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Gagal menghapus profil: ' . $e->getMessage());
        }
    }
}