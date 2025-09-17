<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaksi extends Model
{
    protected $fillable = [
        'customer_id', 'petani_id', 'barang_id', 'jumlah', 'total_harga', 'status'
    ];

    public function customer() {
        return $this->belongsTo(Datadiri::class, 'customer_id');
    }

    public function petani() {
        return $this->belongsTo(Datadiri::class, 'petani_id');
    }

    public function barang() {
        return $this->belongsTo(Barang::class, 'barang_id');
    }
    public function pembayaran()
{
    return $this->hasOne(Pembayaran::class);
}

}
?>
