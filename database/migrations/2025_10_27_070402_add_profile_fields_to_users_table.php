<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('batch')->nullable();
            $table->string('pekerjaan')->nullable();
            $table->string('jawatan')->nullable();
            $table->text('target')->nullable();
            $table->string('image')->nullable(); // gambar peribadi
            $table->string('public_image')->nullable(); // gambar umum
            $table->boolean('is_public')->default(false);
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['batch', 'pekerjaan', 'jawatan', 'target', 'image', 'public_image', 'is_public']);
        });
    }
};
