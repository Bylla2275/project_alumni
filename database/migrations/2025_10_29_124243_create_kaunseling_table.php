<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('kaunseling', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id'); // ID pengguna (pelajar/alumni)
            $table->string('nama_pelajar');
            $table->string('tajuk');
            $table->text('perkara');
            $table->text('butiran')->nullable(); // jika ada
            $table->enum('status', ['Menunggu', 'Diluluskan', 'Ditolak'])->default('Menunggu');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kaunseling');
    }
};
