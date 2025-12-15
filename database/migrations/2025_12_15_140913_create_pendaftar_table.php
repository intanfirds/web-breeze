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
        Schema::create('pendaftar', function (Blueprint $table) {
            $table->id();
            $table->integer('id_lowongan')->foreign('id_lowongan')->references('id')->on('lowongan');
            $table->string('name', 100);
            $table->enum('gender', ['male', 'female']);
            $table->date('dob');
            $table->string('address', 100);
            $table->string('no_telp', 100);
            $table->string('university', 100);
            $table->string('major', 100);
            $table->double('ipk');
            $table->enum('status',['P', 'A', 'R'] )->default('P');
            $table->string('path_cv', 100);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pendaftar');
    }
};
