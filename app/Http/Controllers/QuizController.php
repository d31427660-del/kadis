<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\QuizResult;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class QuizController extends Controller
{
    public function result(Request $request)
    {
        $request->validate([
            'skin_type' => 'required|in:dry,oily,combo,sensitive,normal',
            'skin_goal' => 'required|in:hydra,anti-age,glow,acne',
            'skin_concern' => 'required|in:pores,wrinkles,spots,redness,none',
            'email' => 'nullable|email|max:150',
        ], [
            'skin_type.in' => 'Неверный тип кожи',
            'skin_goal.in' => 'Неверная цель',
            'skin_concern.in' => 'Неверная проблема',
            'email.email' => 'Некорректный email',
        ]);

        $skinType = $request->skin_type;
        $skinGoal = $request->skin_goal;
        $skinConcern = $request->skin_concern;
        $email = $request->email;

        // Save result
        QuizResult::create([
            'user_id' => Auth::id(),
            'session_id' => Session::getId(),
            'skin_type' => $skinType,
            'skin_goal' => $skinGoal,
            'skin_concern' => $skinConcern,
            'email' => $email ?: null,
        ]);

        // Get dynamically recommended products
        $products = $this->getDynamicRecommendations($skinType, $skinGoal, $skinConcern);

        $skinMap = [
            'dry' => 'сухой',
            'oily' => 'жирной',
            'combo' => 'комбинированной',
            'sensitive' => 'чувствительной',
            'normal' => 'нормальной',
        ];

        $goalMap = [
            'hydra' => 'Интенсивное увлажнение',
            'anti-age' => 'Антивозрастной ритуал',
            'glow' => 'Сияние и выравнивание тона',
            'acne' => 'Чистота и матирование',
        ];

        return response()->json([
            'success' => true,
            'result_title' => ($goalMap[$skinGoal] ?? 'Персональный уход') . ' для ' . ($skinMap[$skinType] ?? 'вашей') . ' кожи',
            'result_sub' => '3 средства, идеально подобранных именно для вас',
            'products' => $products,
        ]);
    }

    private function getDynamicRecommendations(string $skinType, string $skinGoal, string $skinConcern)
    {
        // Category IDs: toner/cleanser = [127, 168, 129], serum = [128], cream = [125]
        $cleanserCatIds = array_unique(array_merge([127, 168, 129], \App\Models\Category::whereIn('slug', ['toner', 'face-cleanser', 'cleanser', 'ochishchenie', 'toniki'])->pluck('id')->all()));
        $serumCatIds = array_unique(array_merge([128], \App\Models\Category::whereIn('slug', ['serum', 'serums', 'syvorotki'])->pluck('id')->all()));
        $creamCatIds = array_unique(array_merge([125], \App\Models\Category::whereIn('slug', ['cream', 'creams', 'krema'])->pluck('id')->all()));

        $cleanserQuery = Product::where('is_active', true)->whereIn('category_id', $cleanserCatIds);
        $serumQuery = Product::where('is_active', true)->whereIn('category_id', $serumCatIds);
        $creamQuery = Product::where('is_active', true)->whereIn('category_id', $creamCatIds);

        // Define keywords based on the primary goal
        if ($skinGoal === 'anti-age') {
            $keywords = ['ретинол', 'retinol', 'пептид', 'peptide', 'коллаген', 'collagen', 'anti-age', 'омолож', 'морщин', 'wrinkle'];
            $this->applyKeywords($serumQuery, $keywords);
            $this->applyKeywords($creamQuery, $keywords);
        } elseif ($skinGoal === 'glow') {
            $keywords = ['витамин с', 'vitamin c', 'ниацинамид', 'niacinamide', 'сиян', 'glow', 'осветл', 'bright'];
            $this->applyKeywords($serumQuery, $keywords);
            $this->applyKeywords($creamQuery, $keywords);
        } elseif ($skinGoal === 'acne') {
            $keywords = ['салицил', 'salicylic', 'цинк', 'zinc', 'bha', 'центелл', 'centella', 'успокаив', 'acne', 'акне', 'противовосп'];
            $this->applyKeywords($cleanserQuery, $keywords);
            $this->applyKeywords($serumQuery, $keywords);
            $this->applyKeywords($creamQuery, $keywords);
        } else {
            // hydra / normal
            $keywords = ['гиалур', 'hyaluron', 'увлаж', 'hydra', 'moist', 'water', 'гидрат'];
            $this->applyKeywords($cleanserQuery, $keywords);
            $this->applyKeywords($serumQuery, $keywords);
            $this->applyKeywords($creamQuery, $keywords);
        }

        // Refine recommendations by skin concern if matching products exist
        $concernKeywords = [
            'wrinkles' => ['морщин', 'wrinkle', 'лифтинг', 'lifting', 'упруг'],
            'pores' => ['пор', 'pore', 'себум', 'sebum', 'матир'],
            'spots' => ['пигмент', 'пятн', 'пятна', 'spot', 'осветл'],
            'redness' => ['купероз', 'краснот', 'redness', 'успокаив', 'calm'],
        ];
        if (!empty($concernKeywords[$skinConcern])) {
            $words = $concernKeywords[$skinConcern];
            $refinedSerum = (clone $serumQuery);
            $this->applyKeywords($refinedSerum, $words);
            if ($refinedSerum->exists()) {
                $serumQuery = $refinedSerum;
            }

            $refinedCream = (clone $creamQuery);
            $this->applyKeywords($refinedCream, $words);
            if ($refinedCream->exists()) {
                $creamQuery = $refinedCream;
            }
        }

        // Refine recommendations by skin type if matching products exist
        $typeKeywords = [
            'dry' => ['сух', 'питательн', 'dry', 'питани', 'moist', 'увлаж'],
            'oily' => ['жирн', 'себорегул', 'oil-free', 'матир', 'balance'],
            'sensitive' => ['чувствительн', 'sensitive', 'гипоаллерг', 'успокаив', 'деликат'],
        ];
        if (!empty($typeKeywords[$skinType])) {
            $words = $typeKeywords[$skinType];
            $refinedCleanser = (clone $cleanserQuery);
            $this->applyKeywords($refinedCleanser, $words);
            if ($refinedCleanser->exists()) {
                $cleanserQuery = $refinedCleanser;
            }

            $refinedCream = (clone $creamQuery);
            $this->applyKeywords($refinedCream, $words);
            if ($refinedCream->exists()) {
                $creamQuery = $refinedCream;
            }
        }

        // Fetch cleanser/toner
        $cleanser = $cleanserQuery->first(['id', 'name', 'brand', 'price', 'price_old', 'image', 'rating', 'slug']);
        if (!$cleanser) {
            $cleanser = Product::where('is_active', true)
                ->whereIn('category_id', $cleanserCatIds)
                ->first(['id', 'name', 'brand', 'price', 'price_old', 'image', 'rating', 'slug']);
        }

        // Fetch serum
        $serum = $serumQuery->first(['id', 'name', 'brand', 'price', 'price_old', 'image', 'rating', 'slug']);
        if (!$serum) {
            $serum = Product::where('is_active', true)
                ->whereIn('category_id', $serumCatIds)
                ->first(['id', 'name', 'brand', 'price', 'price_old', 'image', 'rating', 'slug']);
        }

        // Fetch cream
        $cream = $creamQuery->first(['id', 'name', 'brand', 'price', 'price_old', 'image', 'rating', 'slug']);
        if (!$cream) {
            $cream = Product::where('is_active', true)
                ->whereIn('category_id', $creamCatIds)
                ->first(['id', 'name', 'brand', 'price', 'price_old', 'image', 'rating', 'slug']);
        }

        return collect([$cleanser, $serum, $cream])->filter()->values();
    }

    private function applyKeywords($query, array $keywords)
    {
        $query->where(function ($q) use ($keywords) {
            foreach ($keywords as $word) {
                $q->orWhere('name', 'like', "%{$word}%")
                  ->orWhere('description', 'like', "%{$word}%");
            }
        });
    }
}
