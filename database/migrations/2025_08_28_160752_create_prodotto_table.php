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
        Schema::create('prodotto', function (Blueprint $table) {
            $table->id();
            $table->string('nome');
            $table->string('tipo_prodotto');
            $table->foreign('tipo_prodotto')->references('tipo')->on('tipo_prodotto')->onUpdate('cascade')->onDelete('no action');
            $table->text('descrizione');
            $table->string('foto')->nullable();
            $table->text('note_tecniche');
            $table->text('modalita_installazione');
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('prodotto');
    }
};
