<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateBarangTabel extends Migration {
  public function up()
{
    Schema::create('barangs', function (Blueprint $table) {
        $table->id();
        $table->string('nama');
        $table->text('deskripsi');
        $table->integer('harga');
        $table->integer('stok');
        $table->string('gambar')->nullable();
        $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
        $table->timestamps();
    });
}

    public function down(): void {
        Schema::dropIfExists('barang');
    }
};
?>
