<?php

namespace App\Services;

use OpenAI\Laravel\Facades\OpenAI;

class TicketClassifier
{
    /** @return array{category:string, explanation:string, confidence:float} */
    public function classify(string $subject, string $body): array
    {
        if (!filter_var(env('OPENAI_CLASSIFY_ENABLED', false), FILTER_VALIDATE_BOOLEAN)) {
            $cats = ['billing','technical','account','general'];
            $category = $cats[array_rand($cats)];
            return [
                'category' => $category,
                'explanation' => 'Classification disabled; generated a dummy category.',
                'confidence' => mt_rand(50, 95) / 100,
            ];
        }

        $system = <<<SYS
You are an AI ticket classifier. Return STRICT JSON ONLY, no extra text.
Keys: category (one of: billing, technical, account, general), explanation (short), confidence (0..1).
SYS;

        $prompt = "Subject: {$subject}\nBody: {$body}\nReturn JSON now.";

        $resp = OpenAI::chat()->create([
            'model' => config('openai.model', 'gpt-4o-mini'),
            'messages' => [
                ['role' => 'system', 'content' => $system],
                ['role' => 'user', 'content' => $prompt],
            ]
        ]);

        $content = $resp->choices[0]->message->content ?? '{}';
        $data = json_decode($content, true);
        if (!is_array($data) || !isset($data['category'])) {
            $data = [ 'category' => 'general', 'explanation' => 'Fallback classification (invalid JSON from model).', 'confidence' => 0.5 ];
        }
        $data['confidence'] = (float) ($data['confidence'] ?? 0.5);
        $data['category'] = (string) ($data['category'] ?? 'general');
        $data['explanation'] = (string) ($data['explanation'] ?? '');
        return $data;
    }
}
