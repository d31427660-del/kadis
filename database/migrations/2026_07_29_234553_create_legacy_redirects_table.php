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
        Schema::create('legacy_redirects', function (Blueprint $table) {
            $table->id();
            $table->string('source_slug')->unique()->index();
            $table->string('target_type');
            $table->integer('target_id');
            $table->timestamps();
        });

        $path = base_path('kadis.sql');
        if (!file_exists($path)) {
            return;
        }

        $content = file_get_contents($path);
        if (preg_match("/INSERT INTO `oc_url_alias` VALUES\s*(.*?);/s", $content, $matches)) {
            $valuesBlock = $matches[1];
            preg_match_all("/\(\d+,\s*'([^']+)',\s*'([^']+)'\)/", $valuesBlock, $tupleMatches, PREG_SET_ORDER);
            
            $data = [];
            foreach ($tupleMatches as $match) {
                $query = $match[1];
                $slug = $match[2];
                
                if (empty($slug)) {
                    continue;
                }

                $parts = explode('=', $query);
                if (count($parts) === 2) {
                    $type = str_replace('_id', '', $parts[0]);
                    $id = (int)$parts[1];
                    
                    $data[$slug] = [
                        'source_slug' => $slug,
                        'target_type' => $type,
                        'target_id' => $id,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ];
                }
            }
            
            $dataValues = array_values($data);
            foreach (array_chunk($dataValues, 500) as $chunk) {
                DB::table('legacy_redirects')->insert($chunk);
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('legacy_redirects');
    }
};
