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
        Schema::create('kategori_bukus', function (Blueprint $table) {
            $table->id(); $table->string('nama_kategori'); $table->text('deskripsi')->nullable(); $table->timestamps();
        });
        Schema::create('siswas', function (Blueprint $table) {
            $table->id(); $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->string('nis')->unique(); $table->string('kelas'); $table->string('jurusan')->nullable();
            $table->date('tanggal_lahir')->nullable(); $table->enum('status', ['aktif', 'lulus', 'keluar'])->default('aktif'); $table->timestamps();
        });
        Schema::create('bukus', function (Blueprint $table) {
            $table->id(); $table->string('kode_buku')->unique(); $table->string('judul'); $table->string('penulis');
            $table->string('penerbit'); $table->integer('tahun_terbit'); // Pakai integer biar ga error 22003
            $table->foreignId('kategori_id')->constrained('kategori_bukus')->onDelete('cascade');
            $table->string('isbn')->nullable(); $table->integer('jumlah_halaman')->nullable();
            $table->text('deskripsi')->nullable(); $table->integer('stok')->default(0);
            $table->string('lokasi_rak')->nullable(); $table->string('cover_image')->nullable(); $table->timestamps();
        });
        Schema::create('peminjamans', function (Blueprint $table) {
            $table->id(); $table->string('kode_peminjaman')->unique();
            $table->foreignId('siswa_id')->constrained('siswas')->onDelete('cascade');
            $table->foreignId('buku_id')->constrained('bukus')->onDelete('cascade');
            $table->foreignId('admin_id')->constrained('users');
            $table->date('tanggal_pinjam'); $table->date('tanggal_kembali')->nullable(); $table->date('batas_pengembalian');
            $table->enum('status', ['dipinjam', 'dikembalikan', 'terlambat', 'hilang'])->default('dipinjam');
            $table->decimal('denda', 10, 2)->nullable(); $table->text('catatan')->nullable(); $table->timestamps();
        });
        Schema::create('pengembalians', function (Blueprint $table) {
            $table->id(); $table->foreignId('peminjaman_id')->constrained('peminjamans')->onDelete('cascade');
            $table->foreignId('admin_id')->constrained('users'); $table->date('tanggal_kembali_aktual');
            $table->integer('keterlambatan')->default(0); $table->decimal('denda_dibayar', 10, 2)->nullable();
            $table->enum('kondisi_buku', ['baik', 'rusak', 'hilang'])->default('baik'); $table->text('catatan')->nullable(); $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tabel_perpus_lengkap');
    }
};
