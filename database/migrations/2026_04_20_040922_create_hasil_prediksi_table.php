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
    Schema::create('hasil_prediksi', function (Blueprint $table) {
        $table->id();
        $table->foreignId('komoditas_id')->constrained('komoditas')->onDelete('cascade');
        $table->foreignId('provinsi_id')->constrained('provinsi')->onDelete('cascade');
        $table->date('tanggal_prediksi');
        $table->decimal('harga_aktual', 15, 2)->nullable();
        $table->decimal('persentase_perubahan', 8, 2)->nullable();
        $table->boolean('status_lonjakan')->default(0);
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('hasil_prediksi');
    }
};
