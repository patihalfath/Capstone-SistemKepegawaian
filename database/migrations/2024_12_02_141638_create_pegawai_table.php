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
        Schema::create('pegawai', function (Blueprint $table) {
            $table->id();
            $table->string('nip')->nullable();
            $table->string('nama_pegawai');
            $table->string('pangkat')->nullable();
            $table->string('gol')->nullable();
            $table->string('nrp')->nullable();
            $table->LongText('tanda_tangan')->nullable();
            $table->string('alamat')->nullable();
            $table->tinyInteger('gender')->default(0);
            $table->date('tgl_lahir')->nullable();
            $table->foreignId('jabatan_id')->nullable()->constrained(
                table: 'jabatan',
                indexName: 'pegawai_jabatan_id'
            );
            $table->string('foto')->nullable();
            $table->string('telepon', 20)->nullable();
            $table->foreignId('user_id')->nullable()->constrained()->onDelete('cascade'); // Relasi ke tabel user
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        
        Schema::dropIfExists('pegawai');
    }
};
