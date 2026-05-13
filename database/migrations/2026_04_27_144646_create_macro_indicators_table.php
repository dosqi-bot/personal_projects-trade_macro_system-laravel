<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('macro_indicators', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // Contoh: "Retail Sales (MoM)" [cite: 8]
            $table->decimal('actual', 10, 2)->nullable(); // Nilai hasil rilis [cite: 5]
            $table->decimal('forecast', 10, 2)->nullable(); // Nilai prediksi [cite: 5]
            $table->decimal('previous', 10, 2)->nullable(); // Nilai sebelumnya [cite: 5]
            $table->dateTime('release_date'); // Waktu rilis data 
            $table->string('impact')->nullable(); // Analisis: "Strong USD" atau "Weak USD" [cite: 8]
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('macro_indicators');
    }
};
