<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateDatadiriTabel extends Migration
{
    public function up()
    {
        Schema::create('datadiri', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->string('email')->unique();
            $table->string('password');
            $table->enum('role', ['petani', 'customer']);
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('datadiri');
    }
}
