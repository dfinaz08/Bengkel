<?php

use App\Models\User;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('pelanggan', function (Blueprint $table) {
            $table->id();
            $table->string('nomor_ktp');
            $table->string('tempat_tanggal_lahir');
            $table->string('agama');
            $table->text('alamat');
            $table->string('kode_pos');
            $table->string('nomor_telepon');
            $table->unsignedInteger('jumlah_tanggungan');

            $table->string('nama_perusahaan');
            $table->string('alamat_perusahaan');
            $table->string('nomor_telepon_perusahaan');
            $table->string('nama_atasan');
            $table->string('nomor_telepon_atasan');
            $table->string('jabatan');
            $table->unsignedInteger('gaji_perbulan');
            $table->unsignedInteger('total_pendapatan_perbulan');

            $table->string('foto')->nullable();
            $table->string('foto_ktp')->nullable();
            $table->string('foto_kk')->nullable();
            $table->string('foto_slip_gaji')->nullable();

            $table->boolean('terverifikasi')->default(false);
            $table->foreignIdFor(User::class)->constrained()->cascadeOnDelete();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pelanggan');
    }
};
