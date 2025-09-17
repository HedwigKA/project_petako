<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Notifications\Notifiable;

class Datadiri extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $table = 'datadiri';

    protected $fillable = [
        'nama',
        'email',
        'password',
        'role',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    // Relasi: Petani punya banyak barang
    public function barang()
    {
        return $this->hasMany(Barang::class, 'petani_id');
    }

    // Relasi: Petani menerima notifikasi
    public function notifikasis()
    {
        return $this->hasMany(Notifikasi::class, 'petani_id');
    }

    // Relasi: Customer punya banyak transaksi
    public function transaksiSebagaiCustomer()
    {
        return $this->hasMany(Transaksi::class, 'customer_id');
    }

    // Relasi: Petani punya banyak transaksi masuk
    public function transaksiSebagaiPetani()
    {
        return $this->hasMany(Transaksi::class, 'petani_id');
    }
}
