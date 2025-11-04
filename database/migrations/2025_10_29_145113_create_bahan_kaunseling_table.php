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
        Schema::create('bahan_kaunseling', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('description')->nullable();
            $table->string('uploaded_by')->default('Admin Tidak Diketahui');
            $table->string('file_path'); // contoh: uploads/materials/guide.pdf
            $table->timestamps();
        });

        // Kemaskini rekod lama yang NULL
        DB::table('bahan_kaunseling')
            ->whereNull('uploaded_by')
            ->update(['uploaded_by' => 'Admin Tidak Diketahui']);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bahan_kaunseling');
    }
};
