<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('experiences', function (Blueprint $table) {
            $table->string('image')->nullable();
        });

        DB::table('experiences')
            ->where('entreprise', 'INSEED')
            ->whereNull('image')
            ->update(['image' => 'images/inseed.jpg']);
    }

    public function down(): void
    {
        Schema::table('experiences', function (Blueprint $table) {
            $table->dropColumn('image');
        });
    }
};
