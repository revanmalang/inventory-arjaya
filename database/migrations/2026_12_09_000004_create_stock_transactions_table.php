<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('stock_transactions', function (Blueprint $t) {
            $t->id();
            $t->foreignId('item_id')->constrained()->restrictOnDelete();
            $t->foreignId('user_id')->constrained()->restrictOnDelete();
            $t->foreignId('request_id')->nullable()->constrained('item_requests')->nullOnDelete();
            $t->string('type', 3)->index();
            $t->unsignedInteger('jumlah');
            $t->date('tanggal');
            $t->text('keterangan')->nullable();
            $t->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('stock_transactions'); }
};
