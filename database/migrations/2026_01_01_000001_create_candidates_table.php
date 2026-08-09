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
        Schema::create('candidates', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->enum('type', ['wilayah', 'komisariat'])->default('wilayah');
            $table->string('campus')->nullable(); // uinam, unm, unhas
            $table->integer('nomor_urut')->nullable();
            $table->string('nim')->nullable();
            $table->string('faculty')->nullable();
            $table->text('vision');
            $table->text('mission');
            $table->string('photo')->nullable();
            $table->string('slogan')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('candidates');
    }
};
