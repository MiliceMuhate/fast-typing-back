<?php

namespace App\Http\Controllers\Api;

use App\Models\Phrase;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Http;
use App\Http\Controllers\Controller;

class PhraseController extends Controller
{
    /**
     * Get a random phrase to type
     */
    public function getRandomPhrase(): JsonResponse
    {
        $phrase = Phrase::where('is_active', true)
            ->inRandomOrder()
            ->first();

        if (!$phrase) {
            return response()->json([
                'error' => 'No phrases available'
            ], 404);
        }

        return response()->json([
            'id' => $phrase->id,
            'text' => $phrase->text,
            'difficulty' => $phrase->difficulty,
            'language' => $phrase->language,
        ]);
    }

    /**
     * Generate a new phrase using AI
     */
    public function generatePhrase(Request $request): JsonResponse
    {
        try {
            $difficulty = $request->input('difficulty', 'medium');
            $language = $request->input('language', 'pt-BR');

            $phrase = $this->generateWithAI($difficulty, $language);

            if (!$phrase) {
                return response()->json([
                    'error' => 'Failed to generate phrase from AI'
                ], 500);
            }

            // Salvar no banco
            $savedPhrase = Phrase::create([
                'text' => $phrase['text'],
                'difficulty' => $difficulty,
                'language' => $language,
                'length' => strlen($phrase['text']),
                'is_active' => true,
            ]);

            return response()->json([
                'id' => $savedPhrase->id,
                'text' => $savedPhrase->text,
                'difficulty' => $savedPhrase->difficulty,
                'language' => $savedPhrase->language,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Error generating phrase: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Generate phrase using OpenAI API
     */
    private function generateWithAI(string $difficulty, string $language): ?array
    {
        $apiKey = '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';

        if (!$apiKey) {
            // Fallback: retornar uma frase de exemplo se a chave não estiver configurada
            return $this->getFallbackPhrase($difficulty);
        }

        try {
            $prompt = $this->buildPrompt($difficulty, $language);

            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $apiKey,
                'HTTP-Referer' => config('services.openrouter.site_url'),
                'X-Title' => config('services.openrouter.site_name'),
                'Content-Type' => 'application/json',
            ])->post('https://openrouter.ai/api/v1/chat/completions', [
                'model' => 'deepseek/deepseek-r1',
                'messages' => [
                    [
                        'role' => 'user',
                        'content' => $prompt,
                    ]
                ],
                'temperature' => 0.7,
                'max_tokens' => 150,
            ]);

            if ($response->failed()) {
                \Log::error('OpenRouter API Error: ' . $response->body());
                return ['text' => "Error generating phrase: " . $response->body()];
            }

            $content = $response->json('choices.0.message.content');
            
            // Limpar a resposta
            $text = trim($content);
            // Remover aspas, backticks, etc
            $text = preg_replace('/^["\'`]|["\'`]$/', '', $text);
            // Remover quebras de linha
            $text = preg_replace('/[\r\n]+/', ' ', $text);
            // Remover espaços duplos
            $text = preg_replace('/\s+/', ' ', $text);

            return [
                'text' => $text,
            ];
        } catch (\Exception $e) {
            \Log::error('Error generating phrase: ' . $e->getMessage());
            return ['text' => "Error generating phrase: " . $e->getMessage()];
        }
    }

    /**
     * Build prompt for AI based on difficulty
     */
    private function buildPrompt(string $difficulty, string $language): string
    {
        $instructions = match($difficulty) {
            'easy' => 'muito simples e com palavras curtas',
            'hard' => 'complexa com palavras difíceis e acentuação variada',
            default => 'moderada com palavras comuns',
        };

        return "Gere uma frase em português brasileiro que seja $instructions. A frase deve ser apenas uma única linha, sem quebras. Apenas retorne a frase, sem explicações ou aspas.";
    }

    /**
     * Fallback phrases quando API não está disponível
     */
    private function getFallbackPhrase(string $difficulty): array
    {
        $phrases = match($difficulty) {
            'easy' => [
                'O gato subiu no telhado',
                'A lua brilha no céu',
                'O sol nasceu hoje',
            ],
            'hard' => [
                'A concatenação estratégica de vocábulos demonstra a excelência linguística',
                'Precipitações meteorológicas ocasionavam transtornos significativos na mobilidade urbana',
                'A quintessência da sabedoria reside na contemplação profunda dos fenômenos cotidianos',
            ],
            default => [
                'A rápida digitação faz você se tornar mais produtivo',
                'Digite este texto com precisão e velocidade constante',
                'Pratique digitação diariamente para melhorar sua velocidade',
            ],
        };

        return [
            'text' => $phrases[array_rand($phrases)],
        ];
    }

    /**
     * List all active phrases
     */
    public function index(): JsonResponse
    {
        $phrases = Phrase::where('is_active', true)
            ->get(['id', 'text', 'difficulty', 'language', 'length', 'created_at']);

        return response()->json($phrases);
    }

    /**
     * Save a custom phrase
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'text' => 'required|string|max:500',
            'difficulty' => 'nullable|in:easy,medium,hard',
            'language' => 'nullable|string|max:10',
        ]);

        $phrase = Phrase::create([
            'text' => $validated['text'],
            'difficulty' => $validated['difficulty'] ?? 'medium',
            'language' => $validated['language'] ?? 'pt-BR',
            'length' => strlen($validated['text']),
            'is_active' => true,
        ]);

        return response()->json($phrase, 201);
    }
}
