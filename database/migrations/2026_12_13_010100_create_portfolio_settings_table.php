<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('portfolio_settings', function (Blueprint $table) {
            $table->id();
            $table->text('about_intro');
            $table->text('about_body');
            $table->string('contact_email')->nullable();
            $table->string('contact_phone', 40)->nullable();
            $table->string('contact_whatsapp', 40)->nullable();
            $table->timestamps();
        });

        DB::table('portfolio_settings')->insert([
            'id' => 1,
            'about_intro' => 'Je suis étudiant en deuxième année de DUT Génie Informatique à l’EST d’Essaouira.',
            'about_body' => 'Mon parcours m’a permis de découvrir le développement web, la programmation, les bases de données et les réseaux. J’apprécie le travail d’équipe et l’apprentissage par la pratique.',
            'contact_email' => 'adamazarackbachir0@gmail.com',
            'contact_phone' => '+212 783 698 328',
            'contact_whatsapp' => '+212 783 698 328',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('portfolio_settings');
    }
};
