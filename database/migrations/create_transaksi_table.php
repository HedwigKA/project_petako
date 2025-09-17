<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTransaksiTable extends Migration
{
    public function up()
    {
        Schema::create('transaksi', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('barang_id');
            $table->unsignedBigInteger('customer_id');
            $table->unsignedBigInteger('petani_id');
            $table->integer('jumlah');
            $table->integer('total_harga');
            $table->timestamps();

            // Foreign keys
            $table->foreign('barang_id')->references('id')->on('barang')->onDelete('cascade');
            $table->foreign('customer_id')->references('id')->on('datadiri')->onDelete('cascade');
            $table->foreign('petani_id')->references('id')->on('datadiri')->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('transaksi');
    }
}
// ?>