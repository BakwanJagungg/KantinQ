<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Database\Factories\SellerFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class AkunSellerModel extends Authenticatable
{
    use Notifiable;
    use HasFactory;

    protected static function newFactory()
    {
        // Arahkan ke file factory yang benar
        return SellerFactory::new();
    }

    protected $table = 'seller';
    
    protected $fillable = [
        'username', 
        'email', 
        'password',
        'nama_toko',      
        'nomor_hp',       
        'deskripsi_toko', 
        'foto_profil',
        'is_open', 
  
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    public function produks() 
    {
        return $this->hasMany(Produk::class, 'id_seller');
    }
    protected static function booted()
{
    static::updating(function ($seller) {
        if (isset($seller->status_toko)) {
            $seller->is_open = ($seller->status_toko == 'buka' || $seller->status_toko == '1') ? 1 : 0;
            unset($seller->status_toko);
        }
    });
}
}

