<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $table = 'orders';

    protected $fillable = [
        'id_seller', 'id_profil_customer', 'kode_pesanan',
        'total_amount', 'metode_bayar', 'status',
        'status_midtrans', 'snap_token', 'kode_unik',
        'catatan', 'waktu_pengambilan',
        'processed_at', 'ready_at', 'completed_at'
    ];

    public function profilCustomer()
    {
        // Diperbaiki: foreign key di tabel orders adalah id_profil_customer
        return $this->belongsTo(profilCustomer::class, 'id_profil_customer');
    }

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class, 'order_id');
    }

    public function seller()
    {
        return $this->belongsTo(AkunSellerModel::class, 'id_seller');
    }

    public function detailOrders()
    {
        return $this->hasMany(keranjang::class, 'id_order');
    }
}