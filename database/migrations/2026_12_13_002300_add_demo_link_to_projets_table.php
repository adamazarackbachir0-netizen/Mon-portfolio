<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('projets', function (Blueprint $table) {
            $table->string('lien_demo')->nullable();
        });

        DB::table('projets')
            ->where('titre', 'Plateforme de location immobilière')
            ->whereNull('lien_demo')
            ->update(['lien_demo' => 'https://location-essaouira.vercel.app']);
    }

    public function down(): void
    {
        Schema::table('projets', function (Blueprint $table) {
            $table->dropColumn('lien_demo');
        });
    }
};
