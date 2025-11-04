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
        Schema::table('bahan_kaunseling', function (Blueprint $table) {
            DB::table('bahan_kaunseling')
                ->whereNull('uploaded_by')
                ->update(['uploaded_by' => 'Admin Tidak Diketahui']);


           $table->text('uploaded_by')->default('Admin Tidak Diketahui')->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('bahan_kaunseling', function (Blueprint $table) {
            //
        });
    }
};
