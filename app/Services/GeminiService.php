<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class GeminiService
{
    protected string $apiKey;
    protected string $model;
    protected string $baseUrl;

    public function __construct()
    {
        $this->apiKey = config('services.gemini.key', env('GEMINI_API_KEY'));
        $this->model = env('GEMINI_MODEL', 'gemini-2.5-flash');
        $this->baseUrl = 'https://generativelanguage.googleapis.com/v1beta/models/' . $this->model . ':generateContent';
    }

    /**
     * Generate a recipe based on ingredients, cooking tool, and user preferences.
     */
    public function generateRecipe(array $ingredients, string $cookingTool, ?string $preferences = null): ?array
    {
        $ingredientsList = implode(', ', $ingredients);
        $prefText = $preferences ? "Preferensi tambahan pengguna: {$preferences}." : "";

        $prompt = "Kamu adalah koki profesional khusus masyarakat umum di Indonesia. " .
            "Tugas kamu adalah membuat satu resep masakan yang kreatif, hemat, dan praktis berdasarkan bahan-bahan sisa dan alat masak yang disediakan. " .
            "Bahan yang tersedia: {$ingredientsList}. " .
            "Alat masak yang tersedia: {$cookingTool}. " .
            $prefText . " " .
            "Tulis langkah-langkah memasak dengan bahasa yang praktis, mudah dimengerti masyarakat umum, dan berikan tips trik agar hemat. " .
            "Kalkulasi estimasi biaya total untuk membeli porsi bahan tersebut di pasar tradisional Indonesia dalam satuan Rupiah (misal 15000), menggunakan referensi harga bahan makanan terbaru tahun 2026 pasca-inflasi di Indonesia. " .
            "Berikan juga informasi perkiraan gizi dasar secara ringkas. " .
            "Respon harus dikembalikan dalam format JSON bersih dengan struktur berikut: " .
            "{" .
            "  \"title\": \"Nama Resep Kreatif\"," .
            "  \"description\": \"Deskripsi singkat resep yang menarik dan menggugah selera\"," .
            "  \"ingredients\": [\"2 butir telur\", \"1 bungkus mie instan\", \"bawang daun secukupnya\"]," .
            "  \"steps\": [\"Langkah pertama...\", \"Langkah kedua...\"]," .
            "  \"estimated_cost\": 15000," .
            "  \"cooking_time\": 15," .
            "  \"cooking_tool\": \"{$cookingTool}\"," .
            "  \"nutritional_info\": {" .
            "    \"calories\": \"350 kkal\"," .
            "    \"protein\": \"12g\"," .
            "    \"carbs\": \"40g\"," .
            "    \"fat\": \"15g\"" .
            "  }" .
            "}";

        $recipeData = $this->callGemini($prompt);
        if (!$recipeData) {
            return null;
        }

        // Post-processing to normalize nutritional_info
        if (isset($recipeData['nutritional_info'])) {
            $info = $recipeData['nutritional_info'];
            // If it is wrapped in an array, unwrap it
            if (is_array($info) && isset($info[0]) && is_array($info[0])) {
                $info = $info[0];
            }
            // Ensure standard keys exist
            $recipeData['nutritional_info'] = [
                'calories' => $info['calories'] ?? $info['Energi'] ?? $info['energi'] ?? $info['Calories'] ?? null,
                'protein' => $info['protein'] ?? $info['Protein'] ?? null,
                'carbs' => $info['carbs'] ?? $info['Karbohidrat'] ?? $info['karbohidrat'] ?? $info['karbo'] ?? $info['Carbs'] ?? null,
                'fat' => $info['fat'] ?? $info['Lemak'] ?? $info['lemak'] ?? $info['Fat'] ?? null,
            ];
        }

        return $recipeData;
    }

    /**
     * Generate a weekly budget meal plan and shopping list.
     */
    public function generateMealPlan(int $budget, int $days = 5): ?array
    {
        $prompt = "Kamu adalah ahli gizi, koki hemat, dan perencana keuangan untuk masyarakat umum di Indonesia. " .
            "Tugas utama kamu adalah merancang menu makanan sehat dan daftar belanja untuk {$days} hari ke depan dengan total anggaran maksimal Rp {$budget}. " .
            "ATURAN SANGAT PENTING: Total biaya belanja (jumlah seluruh `estimated_price` di dalam `shopping_list`) HARUS KURANG DARI atau SAMA DENGAN anggaran maksimal yaitu Rp {$budget}. Jangan pernah melebihi budget! " .
            "HARGA BAHAN 2026: Gunakan standar harga pasar tradisional Indonesia terbaru untuk tahun 2026 pasca-inflasi/pelemahan Rupiah (misal: telur ayam berkisar Rp 29.000 - Rp 35.000 per kg atau Rp 2.000 - Rp 2.500 per butir, beras premium Rp 15.000 - Rp 18.000 per kg, tempe papan sedang Rp 5.000 - Rp 8.000, minyak goreng Rp 18.000 - Rp 22.000 per liter, bawang merah/putih Rp 35.000 - Rp 45.000 per kg, cabai rawit Rp 50.000 - Rp 80.000 per kg, mie instan Rp 3.500 - Rp 4.500 per bungkus). Jangan menggunakan harga usang tahun-tahun sebelumnya! " .
            "LOGIKA KUANTITAS DAN DURASI: Sesuaikan kuantitas bahan dengan durasi hari ({$days} hari). Jangan menyarankan membeli bahan dalam kemasan besar yang memakan seluruh budget jika durasinya singkat. Sebagai contoh: untuk rencana makan 3 hari dengan budget Rp 100.000, JANGAN memasukkan beras 5 kg (Rp 75.000) ke daftar belanja; cukup beras 1 kg atau eceran (Rp 15.000) agar total belanjaan logis dan hemat! " .
            "Pilihlah bahan yang murah seperti telur, tahu, tempe, dan batasi ayam/daging jika anggaran belanja ketat. " .
            "Lakukan kalkulasi penjumlahan matematika secara akurat sebelum memberikan respons, dan pastikan jumlah seluruh `estimated_price` di `shopping_list` benar-benar di bawah atau sama dengan Rp {$budget}. " .
            "Desainlah menu harian agar efisien (cross-cooking), misalnya jika membeli ayam atau tempe, bahan tersebut bisa diolah menjadi beberapa menu variatif di hari-hari berikutnya agar hemat dan tidak mubazir. " .
            "Respon harus dikembalikan dalam format JSON bersih dengan struktur berikut: " .
            "{" .
            "  \"weekly_budget\": {$budget}," .
            "  \"days\": [" .
            "    {" .
            "      \"day_number\": 1," .
            "      \"meals\": {" .
            "        \"breakfast\": {" .
            "          \"title\": \"Nasi Goreng Mentega\"," .
            "          \"cost\": 5000," .
            "          \"nutritional_summary\": \"Energi yang cukup (320 kkal)\"" .
            "        }," .
            "        \"lunch\": {" .
            "          \"title\": \"Tumis Tempe Kecap + Telur Ceplok\"," .
            "          \"cost\": 8000," .
            "          \"nutritional_summary\": \"Tinggi protein (450 kkal)\"" .
            "        }," .
            "        \"dinner\": {" .
            "          \"title\": \"Sup Telur Sayuran\"," .
            "          \"cost\": 6000," .
            "          \"nutritional_summary\": \"Hangat dan ringan (250 kkal)\"" .
            "        }" .
            "      }" .
            "    }" .
            "  ]," .
            "  \"shopping_list\": [" .
            "    {\"item\": \"Tempe 1 papan\", \"estimated_price\": 5000}," .
            "    {\"item\": \"Telur 1/2 kg\", \"estimated_price\": 16000}" .
            "  ]," .
            "  \"tips\": [" .
            "    \"Belilah sayuran di pasar pagi hari agar lebih murah dan segar.\"," .
            "    \"Masaklah nasi dalam porsi pas untuk satu hari.\"" .
            "  ]" .
            "}";

        return $this->callGemini($prompt);
    }

    /**
     * Send request to Gemini API (or OpenRouter if configured) and parse the response with fallback.
     */
    protected function callGemini(string $prompt): ?array
    {
        // Try Native Gemini first if Key is set
        if ($this->apiKey) {
            Log::info('GeminiService: Attempting to call Native Gemini API...');
            $result = $this->callNativeGemini($prompt);
            if ($result) {
                return $result;
            }
            Log::warning('GeminiService: Native Gemini API failed or returned error. Checking fallback...');
        }

        // Try OpenRouter fallback if API Key is configured
        if (env('OPENROUTER_API_KEY')) {
            Log::info('GeminiService: Attempting to call OpenRouter API as fallback...');
            $result = $this->callOpenRouter($prompt);
            if ($result) {
                return $result;
            }
            Log::error('GeminiService: OpenRouter API fallback failed.');
        }

        Log::error('GeminiService: No API services succeeded or were configured.');
        return null;
    }

    /**
     * Call native Google Gemini API directly.
     */
    protected function callNativeGemini(string $prompt): ?array
    {
        try {
            $response = Http::connectTimeout(10)
                ->timeout(90)
                ->withOptions([
                    'curl' => [
                        CURLOPT_IPRESOLVE => CURL_IPRESOLVE_V4,
                        CURLOPT_NOSIGNAL => 1,
                        CURLOPT_DNS_CACHE_TIMEOUT => 600,
                    ]
                ])
                ->withHeaders([
                    'Content-Type' => 'application/json',
                ])->post($this->baseUrl . '?key=' . $this->apiKey, [
                    'contents' => [
                        [
                            'parts' => [
                                ['text' => $prompt]
                            ]
                        ]
                    ],
                    'generationConfig' => [
                        'responseMimeType' => 'application/json'
                    ]
                ]);

            if ($response->failed()) {
                Log::error('Gemini API Error: ' . $response->status() . ' - ' . $response->body());
                return null;
            }

            $result = $response->json();
            $text = $result['candidates'][0]['content']['parts'][0]['text'] ?? '';

            if (empty($text)) {
                Log::error('Gemini returned empty text response.');
                return null;
            }

            // Extract only the JSON portion from the response to strip any garbage text
            $firstBrace = strpos($text, '{');
            $lastBrace = strrpos($text, '}');
            if ($firstBrace !== false && $lastBrace !== false && $lastBrace > $firstBrace) {
                $text = substr($text, $firstBrace, $lastBrace - $firstBrace + 1);
            }
            $text = trim($text);
            
            $data = json_decode($text, true);

            if (json_last_error() !== JSON_ERROR_NONE) {
                Log::error('Failed to parse JSON response from Gemini: ' . json_last_error_msg() . ' Raw text: ' . $text);
                return null;
            }

            return $data;

        } catch (\Exception $e) {
            Log::error('Gemini Service Exception: ' . $e->getMessage());
            return null;
        }
    }

    /**
     * Send request to OpenRouter API and parse the response.
     */
    protected function callOpenRouter(string $prompt): ?array
    {
        $openRouterKey = env('OPENROUTER_API_KEY');
        $model = env('OPENROUTER_MODEL', 'google/gemini-2.5-flash');

        try {
            $response = Http::connectTimeout(10)
                ->timeout(60)
                ->withOptions([
                    'curl' => [
                        CURLOPT_IPRESOLVE => CURL_IPRESOLVE_V4,
                        CURLOPT_NOSIGNAL => 1,
                        CURLOPT_DNS_CACHE_TIMEOUT => 600,
                    ]
                ])
                ->withHeaders([
                    'Authorization' => 'Bearer ' . $openRouterKey,
                    'Content-Type' => 'application/json',
                    'HTTP-Referer' => 'http://localhost:8000',
                    'X-Title' => 'SekosWeb',
                ])->post('https://openrouter.ai/api/v1/chat/completions', [
                    'model' => $model,
                    'messages' => [
                        ['role' => 'user', 'content' => $prompt]
                    ],
                    'response_format' => ['type' => 'json_object'],
                    'max_tokens' => 3000
                ]);

            if ($response->failed()) {
                Log::error('OpenRouter API Error: ' . $response->body());
                return null;
            }

            $result = $response->json();
            $text = $result['choices'][0]['message']['content'] ?? '';

            if (empty($text)) {
                Log::error('OpenRouter returned empty content.');
                return null;
            }

            // Extract only the JSON portion from the response to strip any garbage text
            $firstBrace = strpos($text, '{');
            $lastBrace = strrpos($text, '}');
            if ($firstBrace !== false && $lastBrace !== false && $lastBrace > $firstBrace) {
                $text = substr($text, $firstBrace, $lastBrace - $firstBrace + 1);
            }
            $text = trim($text);

            $data = json_decode($text, true);

            if (json_last_error() !== JSON_ERROR_NONE) {
                Log::error('Failed to parse JSON response from OpenRouter: ' . json_last_error_msg() . ' Raw text: ' . $text);
                return null;
            }

            return $data;

        } catch (\Exception $e) {
            Log::error('OpenRouter Service Exception: ' . $e->getMessage());
            return null;
        }
    }
}
