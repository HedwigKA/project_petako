<?php


use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateNotifikasisTabel extends Migration
{
    public function up()
{
    Schema::create('notifikasis', function (Blueprint $table) {
        $table->id();
        $table->foreignId('user_id'); // petani
        $table->string('pesan');
        $table->timestamps();
    });
}
    public function down()
    {
        Schema::dropIfExists('notifikasi');
    }
}

?>