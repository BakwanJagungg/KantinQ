<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\AkunCustomer; 
use App\Models\AkunSellerModel;
use Illuminate\Support\Facades\Hash;

class RegisterController extends Controller
{
    
    public function showRegistrationForm()
    {
        return view('auth.unified-auth');
    }

   
    public function processRegistration(Request $request)
    {
     
        $commonRules = [
            'role' => 'required|in:customer,seller',
            'email' => 'required|string|email|max:255', 
            'password' => 'required|string|min:8|confirmed',
        ];

        // 2. Tambahan aturan khusus berdasarkan role
        if ($request->role === 'customer') {
            $commonRules['username'] = 'required|string|max:255';
            $commonRules['email'] .= '|unique:users,email'; 
        }

        if ($request->role === 'seller') {
            $commonRules['nama_toko'] = 'required|string|max:255';
            $commonRules['username'] = 'required|string|max:255'; 
            $commonRules['nomor_hp'] = 'required|string|max:20';
        }

        
        $request->validate($commonRules);

        if ($request->role === 'customer') {
            AkunCustomer::create([
                'name' => $request->username, 
                'email' => $request->email,
                'password' => Hash::make($request->password),
                
            ]);

            return redirect('/login')->with('success', 'Akun Customer berhasil dibuat! Silakan Sign In.');
        }
        
        if ($request->role === 'seller') {
            AkunSellerModel::create([
                'nama_toko' => $request->nama_toko,
                'username' => $request->username,
                'email' => $request->email,
                'nomor_hp' => $request->nomor_hp,
                'password' => Hash::make($request->password),
                'is_open' => 0, 
            ]);

            return redirect('/login')->with('success', 'Akun Seller berhasil dibuat! Silakan Sign In.')->with('login_type', 'seller');
        }

       
        return back()->withErrors(['role' => 'Terjadi kesalahan sistem, silakan coba lagi.']);
    }
}