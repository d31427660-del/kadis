<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Fix category typo "Рекомандовано" -> "Рекомендовано"
        $categories = DB::table('categories')->where('name', 'like', '%Рекомандовано%')->get(['id', 'name']);
        foreach ($categories as $cat) {
            DB::table('categories')
                ->where('id', $cat->id)
                ->update(['name' => str_ireplace('Рекомандовано', 'Рекомендовано', $cat->name)]);
        }

        // Decode double-encoded HTML entities in product brands & names
        $products = DB::table('products')
            ->where('brand', 'like', '%&amp;%')
            ->orWhere('name', 'like', '%&amp;%')
            ->get(['id', 'name', 'brand']);

        foreach ($products as $p) {
            DB::table('products')
                ->where('id', $p->id)
                ->update([
                    'name' => html_entity_decode((string)$p->name, ENT_QUOTES | ENT_HTML5, 'UTF-8'),
                    'brand' => $p->brand !== null ? html_entity_decode((string)$p->brand, ENT_QUOTES | ENT_HTML5, 'UTF-8') : null,
                ]);
        }
    }

    public function down(): void
    {
        // Data normalization migration is safely non-reversible
    }
};
