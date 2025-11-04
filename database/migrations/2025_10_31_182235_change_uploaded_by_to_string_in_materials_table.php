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
            // Tukar uploaded_by kepada string
            $table->string('uploaded_by')->nullable()->change();
        });
    }

    public function down()
    {
        Schema::table('bahan_kaunseling', function (Blueprint $table) {
            $table->unsignedBigInteger('uploaded_by')->nullable()->change();
        });
    }
};
