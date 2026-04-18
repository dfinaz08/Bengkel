<?php

use App\Enums\StatusUnit;
use App\Models\Blok;
use App\Models\Pemasaran;
use App\Models\Tipe;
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
        Schema::create('unit', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->string('slug')->nullable();
            $table->string('foto');
            $table->string('status')->default(StatusUnit::TERSEDIA);
            $table->foreignIdFor(Tipe::class)->constrained()->cascadeOnDelete();
            $table->foreignIdFor(Blok::class)->constrained()->cascadeOnDelete();
            $table->foreignIdFor(Pemasaran::class)->constrained()->cascadeOnDelete();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('unit');
    }
};
