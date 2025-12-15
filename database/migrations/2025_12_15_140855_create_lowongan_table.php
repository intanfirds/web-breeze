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
        Schema::create('lowongan', function (Blueprint $table) {
            $table->id()->autoIncrement();
            $table->integer('dept_id')->foreign('dept_id')->references('id')->on('departement');
            $table->string('posisi', 225);
            $table->integer('quota');
            $table->string('deskripsi', 225);
            $table->timestamps();
            $table->date('user_created')->nullable();
            $table->date('user_updated')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('lowongan');
    }
};
