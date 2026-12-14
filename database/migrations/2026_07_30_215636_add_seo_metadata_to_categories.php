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
        Schema::table('categories', function (Blueprint $table) {
            $table->string('meta_title')->nullable()->after('description');
            $table->string('meta_description', 512)->nullable()->after('meta_title');
        });

        $path = base_path('kadis.sql');
        if (!file_exists($path)) {
            return;
        }

        $content = file_get_contents($path);
        $valuesStr = null;
        
        // Find the line that contains category descriptions dumping
        foreach (explode("\n", $content) as $line) {
            if (str_starts_with($line, "INSERT INTO `oc_category_description` VALUES")) {
                $valuesStr = trim(substr($line, strlen("INSERT INTO `oc_category_description` VALUES")));
                if (str_ends_with($valuesStr, ";")) {
                    $valuesStr = substr($valuesStr, 0, -1);
                }
                break;
            }
        }

        if (!$valuesStr) {
            return;
        }

        // Parsing state machine
        $tuples = [];
        $currentTuple = [];
        $inString = false;
        $escaped = false;
        $currentVal = [];

        $length = strlen($valuesStr);
        for ($i = 0; $i < $length; $i++) {
            $char = $valuesStr[$i];

            if ($inString) {
                if ($escaped) {
                    if ($char === 'r') {
                        $currentVal[] = "\r";
                    } elseif ($char === 'n') {
                        $currentVal[] = "\n";
                    } elseif ($char === 't') {
                        $currentVal[] = "\t";
                    } else {
                        $currentVal[] = $char;
                    }
                    $escaped = false;
                } elseif ($char === '\\') {
                    $escaped = true;
                } elseif ($char === "'") {
                    $inString = false;
                    $currentTuple[] = implode('', $currentVal);
                    $currentVal = [];
                } else {
                    $currentVal[] = $char;
                }
            } else {
                if ($char === "'") {
                    $inString = true;
                    $currentVal = [];
                } elseif ($char === '(') {
                    $currentTuple = [];
                } elseif ($char === ')') {
                    $tuples[] = $currentTuple;
                } elseif (ctype_digit($char)) {
                    $num = [];
                    while ($i < $length && ctype_digit($valuesStr[$i])) {
                        $num[] = $valuesStr[$i];
                        $i++;
                    }
                    $i--;
                    $currentTuple[] = (int)implode('', $num);
                }
            }
        }

        foreach ($tuples as $tuple) {
            if (count($tuple) >= 7 && $tuple[1] === 1) {
                $categoryId = $tuple[0];
                $name = $tuple[2];
                $description = htmlspecialchars_decode(html_entity_decode($tuple[3], ENT_QUOTES | ENT_HTML5, 'UTF-8'));
                $metaTitle = htmlspecialchars_decode(html_entity_decode($tuple[4], ENT_QUOTES | ENT_HTML5, 'UTF-8'));
                $metaDescription = htmlspecialchars_decode(html_entity_decode($tuple[5], ENT_QUOTES | ENT_HTML5, 'UTF-8'));

                $updateData = [
                    'meta_title' => $metaTitle ?: null,
                    'meta_description' => $metaDescription ?: null,
                ];

                // Update description only if the legacy one is not empty
                if (!empty(trim($description))) {
                    $updateData['description'] = $description;
                }

                DB::table('categories')
                    ->where('id', $categoryId)
                    ->update($updateData);
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('categories', function (Blueprint $table) {
            $table->dropColumn(['meta_title', 'meta_description']);
        });
    }
};
