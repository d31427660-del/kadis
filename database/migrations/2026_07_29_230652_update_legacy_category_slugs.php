<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        DB::table('categories')->where('slug', 'xity-prodaz')->update(['slug' => 'xity-prodazh']);
        DB::table('categories')->where('slug', 'akcii')->update(['slug' => 'aktsii']);
        DB::table('categories')->where('slug', 'krem-dlia-licalosyonemulsiiagel')->update(['slug' => 'korejskij-krem-dlya-lica']);
        DB::table('categories')->where('slug', 'bbcc-kremykusony')->update(['slug' => 'bb-cc-kremy']);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::table('categories')->where('slug', 'xity-prodazh')->update(['slug' => 'xity-prodaz']);
        DB::table('categories')->where('slug', 'aktsii')->update(['slug' => 'akcii']);
        DB::table('categories')->where('slug', 'korejskij-krem-dlya-lica')->update(['slug' => 'krem-dlia-licalosyonemulsiiagel']);
        DB::table('categories')->where('slug', 'bb-cc-kremy')->update(['slug' => 'bbcc-kremykusony']);
    }
};
