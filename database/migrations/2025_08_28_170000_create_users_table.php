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
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('nome_cognome');
            $table->date('data_di_nascita')->nullable();
            $table->string('specializzazione')->nullable();
            $table->string('username')->unique();
            $table->foreignId('centro_assistenza_id')->nullable()->constrained('centro_assistenza')->onUpdate('cascade')->onDelete('set null');
            $table->tinyInteger('ruolo'); //2 tecnico 3 staff
            $table->string('tipo_prodotto')->nullable();
            $table->foreign('tipo_prodotto')->references('tipo')->on('tipo_prodotto')->onUpdate('cascade')->onDelete('set null');
            $table->string('password');
            $table->rememberToken();
            $table->timestamps();
        });

        /*
        Schema::create('password_reset_tokens', function (Blueprint $table) {
            $table->string('email')->primary();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        }); */

        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->foreignId('user_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
        //Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('sessions');
    }
};
