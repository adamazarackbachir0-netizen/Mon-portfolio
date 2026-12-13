<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('parcours')
            ->whereNull('image')
            ->where('diplome', 'Baccalauréat scientifique')
            ->update(['image' => 'images/lycee-abeche.jpg']);

        DB::table('parcours')
            ->whereNull('image')
            ->where('diplome', 'DUT Génie Informatique — en cours')
            ->update(['image' => 'images/este-essaouira.jpg']);
    }

    public function down(): void
    {
        DB::table('parcours')
            ->where('image', 'images/lycee-abeche.jpg')
            ->update(['image' => null]);

        DB::table('parcours')
            ->where('image', 'images/este-essaouira.jpg')
            ->update(['image' => null]);
    }
};
