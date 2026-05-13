<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('trading_journals', function (Blueprint $table) {
            $table->id();
            $table->string('pair');
            $table->enum('type', ['long', 'short']);
            $table->decimal('leverage', 8, 2);
            $table->decimal('entry_price', 18, 8);
            $table->decimal('margin', 18, 8);
            $table->decimal('stop_loss', 18, 8);
            $table->decimal('take_profit', 18, 8);

            // Tambahkan kolom penutup di sini supaya jadi satu kesatuan
            $table->decimal('exit_price', 18, 8)->nullable();
            $table->decimal('final_pnl', 18, 8)->nullable();
            $table->string('status')->default('active');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('trading_journals');
    }
};
