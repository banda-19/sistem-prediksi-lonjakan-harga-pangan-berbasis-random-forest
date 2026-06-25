<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
   public function up()
{
    Schema::create('harga_pangan', function (Blueprint $table) {
        $table->id();
        $table->foreignId('komoditas_id')->constrained('komoditas')->onDelete('cascade');
        $table->foreignId('provinsi_id')->constrained('provinsi')->onDelete('cascade');
        $table->date('tanggal');
        $table->decimal('harga', 15, 2);
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('harga_pangan');
    }
};
