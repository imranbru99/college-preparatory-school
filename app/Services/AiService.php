<?php

namespace App\Services;

use App\Models\ChatLog;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class AiService
{
    /** @var array<int, array{q: string, a: string}> */
    protected array $faq = [
        [
            'q' => 'lawrenceville college preparatory school admissions',
            'a' => 'Collegegate College Preparatory School offers grades 9-12 admissions tours across Central New Jersey.',
        ],
        [
            'q' => 'college-preparatory-school pathway planning',
            'a' => 'Counselors map specialty pathways before schedule lock.',
        ],
        [
            'q' => 'advising seminar ap blocks',
            'a' => 'Advising Seminar blocks tie AP course loads to counselor milestones families review before senior year.',
        ],
        [
            'q' => 'counseling college-preparatory-school',
            'a' => 'Counseling sessions cover college, career, and wellness with notes on the student record.',
        ],
        [
            'q' => 'official transcript request',
            'a' => 'Transcript requests queue with registrar approval and recipient tracking.',
        ],
        [
            'q' => 'campus events lawrenceville',
            'a' => 'Events sell tickets and volunteer slots through campus programs.',
        ],
        [
            'q' => 'metro regional area',
            'a' => 'We serve Lawrenceville, Princeton, Trenton, Hamilton & Central New Jersey.',
        ],
        [
            'q' => 'whatsapp book tour',
            'a' => 'Message Collegegate on WhatsApp or call (609) 555-7603 to book a tour.',
        ],
    ];

    public function chat(string $message, ?string $sessionId = null): array
    {
        $reply = null;
        $source = 'demo';

        if ($key = config('services.openai.key')) {
            try {
                $reply = $this->callOpenAi($message, $key);
                $source = 'openai';
            } catch (\Throwable) {
                $reply = null;
            }
        }

        if (! $reply && ($gemini = config('services.gemini.key'))) {
            try {
                $reply = $this->callGemini($message, $gemini);
                $source = 'gemini';
            } catch (\Throwable) {
                $reply = null;
            }
        }

        if (! $reply) {
            $reply = $this->demoReply($message);
            $source = 'demo';
        }

        ChatLog::query()->create([
            'session_id' => $sessionId,
            'message' => $message,
            'reply' => $reply,
            'source' => $source,
        ]);

        return ['reply' => $reply, 'source' => $source];
    }

    public function generate(string $type, string $prompt): string
    {
        $message = match ($type) {
            'blog' => "Write a concise SEO blog post outline and intro for an asbestos testing laboratory about: {$prompt}",
            'description' => "Write a compelling service description for asbestos testing / lab analysis: {$prompt}",
            'automation' => "Suggest 5 practical AI automations for an asbestos testing SME ERP related to: {$prompt}",
            'troubleshoot' => "Troubleshoot this asbestos testing / lab operations issue with clear steps: {$prompt}",
            default => $prompt,
        };

        $result = $this->chat($message);

        return $result['reply'];
    }

    protected function demoReply(string $message): string
    {
        $hay = Str::lower($message);
        $best = null;
        $bestScore = 0;

        foreach ($this->faq as $item) {
            $score = 0;
            foreach (explode(' ', $item['q']) as $word) {
                if ($word !== '' && str_contains($hay, $word)) {
                    $score++;
                }
            }
            if ($score > $bestScore) {
                $bestScore = $score;
                $best = $item['a'];
            }
        }

        if ($best && $bestScore > 0) {
            return $best;
        }

        return 'Thanks for reaching Collegegate College Preparatory School. We help Lawrenceville families with 9-12 admissions, specialty pathways, counseling, and transcripts. Ask about a tour — or call (609) 555-7603.';
    }

    protected function callOpenAi(string $message, string $key): string
    {
        $response = Http::withToken($key)
            ->timeout(30)
            ->post('https://api.openai.com/v1/chat/completions', [
                'model' => config('services.openai.model', 'gpt-4o-mini'),
                'messages' => [
                    [
                        'role' => 'system',
                        'content' => 'You are the Collegegate College Preparatory School assistant for a Lawrenceville, NJ grades 9-12 college preparatory school. Be concise about admissions, pathways, counseling, transcripts, and events. Never invent guaranteed placement or scholarship outcomes.',
                    ],
                    ['role' => 'user', 'content' => $message],
                ],
                'temperature' => 0.4,
            ]);

        $response->throw();

        return (string) data_get($response->json(), 'choices.0.message.content', 'Unable to generate a response.');
    }

    protected function callGemini(string $message, string $key): string
    {
        $model = config('services.gemini.model', 'gemini-1.5-flash');
        $response = Http::timeout(30)
            ->post("https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent?key={$key}", [
                'contents' => [
                    [
                        'parts' => [
                            ['text' => "You are the Collegegate College Preparatory School assistant for a Lawrenceville, NJ grades 9-12 college preparatory school. Be concise about admissions, pathways, counseling, transcripts, and events. Never invent guaranteed placement or scholarship outcomes.
{$message}"],
                        ],
                    ],
                ],
            ]);

        $response->throw();

        return (string) data_get($response->json(), 'candidates.0.content.parts.0.text', 'Unable to generate a response.');
    }
}
