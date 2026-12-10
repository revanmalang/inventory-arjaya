<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('items', function (Blueprint $t) {
            $t->id();
            $t->string('kode', 50)->unique();
            $t->string('nama');
            $t->string('kategori', 100);
            $t->string('satuan', 30);
            $t->unsignedInteger('stok')->default(0);
            $t->unsignedInteger('minimum_stok')->default(0);
            $t->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('items'); }
};
