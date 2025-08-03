<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('anggotas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pendidikan_id')->nullable()->constrained();
            $table->foreignId('keahlian_id')->nullable()->constrained();
            $table->string('nama');
            $table->string('jeniskelamin');
            $table->integer('usia');
            $table->string('ttl');
            $table->date('tgl');
            $table->string('alamat');
            $table->string('pekerjaan');
            $table->integer('nohp');
            $table->string('image');
            $table->timestamps();
        });

        Schema::create('anggota_keahlian', function (Blueprint $table){
            $table->id();
            $table->foreignId('keahlian_id')->constrained();
            $table->foreignId('anggota_id')->constrained();
        });

    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('anggota_keahlian');
        Schema::dropIfExists('anggotas');
    }
};