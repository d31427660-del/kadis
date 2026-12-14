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
        DB::table('categories')->where('slug', 'dlia-lica')->update(['slug' => 'uhod-za-licom']);
        DB::table('categories')->where('slug', 'dlia-tela-121')->update(['slug' => 'uxld-za-telom']);
        DB::table('categories')->where('slug', 'dlia-volos')->update(['slug' => 'dlja-volos_']);
        DB::table('categories')->where('slug', 'patci')->update(['slug' => 'korejskie-patchi']);
        DB::table('categories')->where('slug', 'dlia-ruk')->update(['slug' => 'dlja-ruk']);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::table('categories')->where('slug', 'uhod-za-licom')->update(['slug' => 'dlia-lica']);
        DB::table('categories')->where('slug', 'uxld-za-telom')->update(['slug' => 'dlia-tela-121']);
        DB::table('categories')->where('slug', 'dlja-volos_')->update(['slug' => 'dlia-volos']);
        DB::table('categories')->where('slug', 'korejskie-patchi')->update(['slug' => 'patci']);
        DB::table('categories')->where('slug', 'dlja-ruk')->update(['slug' => 'dlia-ruk']);
    }
};
