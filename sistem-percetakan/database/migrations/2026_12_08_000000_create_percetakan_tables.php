<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tb_pelanggan', function (Blueprint $table) {
            $table->integer('pel_id')->autoIncrement()->primary();
            $table->string('pel_nama', 100);
            $table->text('pel_alamat');
            $table->string('pel_hp', 30);
        });

        Schema::create('tb_layanan', function (Blueprint $table) {
            $table->integer('lay_id')->autoIncrement()->primary();
            $table->string('lay_jenis', 100);
            $table->integer('lay_harga');
        });

        Schema::create('tb_users', function (Blueprint $table) {
            $table->integer('user_id')->autoIncrement()->primary();
            $table->string('user_name', 50)->unique();
            $table->string('user_password', 256);
            $table->string('user_namalengkap', 100);
            $table->tinyInteger('user_aktif')->default(1);
        });

        Schema::create('tb_transaksi', function (Blueprint $table) {
            $table->integer('trans_id')->autoIncrement()->primary();
            $table->integer('trans_id_pelanggan');
            $table->integer('trans_id_layanan');
            $table->date('trans_tgl_masuk');
            $table->date('trans_tgl_selesai');
            $table->integer('trans_berat');
            $table->integer('trans_total');

            $table->index('trans_id_pelanggan');
            $table->index('trans_id_layanan');
            $table->foreign('trans_id_pelanggan')->references('pel_id')->on('tb_pelanggan')->restrictOnDelete()->cascadeOnUpdate();
            $table->foreign('trans_id_layanan')->references('lay_id')->on('tb_layanan')->restrictOnDelete()->cascadeOnUpdate();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tb_transaksi');
        Schema::dropIfExists('tb_users');
        Schema::dropIfExists('tb_layanan');
        Schema::dropIfExists('tb_pelanggan');
    }
};
