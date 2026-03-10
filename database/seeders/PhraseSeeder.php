<?php

namespace Database\Seeders;

use App\Models\Phrase;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PhraseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $phrases = [
            // Fácil
            ['text' => 'O gato subiu no telhado', 'difficulty' => 'easy', 'language' => 'pt-BR'],
            ['text' => 'A lua brilha no céu', 'difficulty' => 'easy', 'language' => 'pt-BR'],
            ['text' => 'O sol nasceu hoje cedo', 'difficulty' => 'easy', 'language' => 'pt-BR'],
            ['text' => 'Que dia lindo para passear', 'difficulty' => 'easy', 'language' => 'pt-BR'],
            ['text' => 'A chuva caiu ontem à noite', 'difficulty' => 'easy', 'language' => 'pt-BR'],
            ['text' => 'Eu gosto de brincar no parque', 'difficulty' => 'easy', 'language' => 'pt-BR'],
            ['text' => 'O livro está sobre a mesa', 'difficulty' => 'easy', 'language' => 'pt-BR'],

            // Médio
            ['text' => 'A rápida digitação faz você se tornar mais produtivo', 'difficulty' => 'medium', 'language' => 'pt-BR'],
            ['text' => 'Digitar com precisão e velocidade é uma habilidade importante', 'difficulty' => 'medium', 'language' => 'pt-BR'],
            ['text' => 'O conhecimento é fundamental para o desenvolvimento profissional', 'difficulty' => 'medium', 'language' => 'pt-BR'],
            ['text' => 'Investir em educação sempre traz bons retornos no futuro', 'difficulty' => 'medium', 'language' => 'pt-BR'],
            ['text' => 'A tecnologia transforma a maneira como vivemos e trabalhamos', 'difficulty' => 'medium', 'language' => 'pt-BR'],
            ['text' => 'Sempre é importante manter o foco nas metas estabelecidas', 'difficulty' => 'medium', 'language' => 'pt-BR'],

            // Difícil
            ['text' => 'A concatenação estratégica de vocábulos demonstra excelência linguística', 'difficulty' => 'hard', 'language' => 'pt-BR'],
            ['text' => 'Precipitações meteorológicas ocasionavam transtornos significativos na mobilidade urbana', 'difficulty' => 'hard', 'language' => 'pt-BR'],
            ['text' => 'A quintessência da sabedoria reside na contemplação profunda dos fenômenos', 'difficulty' => 'hard', 'language' => 'pt-BR'],
            ['text' => 'Implementação de metodologias otimizadas potencializa a produtividade organizacional', 'difficulty' => 'hard', 'language' => 'pt-BR'],
            ['text' => 'O florescimento intelectual é consequência da perseverança e dedicação constante', 'difficulty' => 'hard', 'language' => 'pt-BR'],
            ['text' => 'Compreender a complexidade das estruturas semânticas aprofunda nosso conhecimento linguístico', 'difficulty' => 'hard', 'language' => 'pt-BR'],
        ];

        foreach ($phrases as $phrase) {
            Phrase::create([
                'text' => $phrase['text'],
                'difficulty' => $phrase['difficulty'],
                'language' => $phrase['language'],
                'length' => strlen($phrase['text']),
                'is_active' => true,
            ]);
        }
    }
}
