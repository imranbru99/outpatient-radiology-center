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
            'q' => 'xray walk in hours charlotte',
            'a' => 'Beamhaven offers walk-in X-ray during Mon–Fri 7:30am–6pm and Sat 8am–12pm — capacity permitting.',
        ],
        [
            'q' => 'ultrasound prep fasting',
            'a' => 'Abdomen ultrasound often needs fasting. Confirm prep when you book.',
        ],
        [
            'q' => 'dexa bone density appointment',
            'a' => 'DEXA is scheduled; bring prior reports if you have them.',
        ],
        [
            'q' => 'fluoroscopy contrast prep',
            'a' => 'Fluoro prep depends on the study. We send instructions with confirmation.',
        ],
        [
            'q' => 'concord gastonia service area',
            'a' => 'We serve Charlotte, Concord, Gastonia, and Metro NC referring clinics.',
        ],
        [
            'q' => 'insurance self pay estimate',
            'a' => 'Estimates depend on exam type. Call (704) 555-0413 for a range.',
        ],
        [
            'q' => 'results portal copy',
            'a' => 'Results route to the portal; disc/USB copies can be requested after the read.',
        ],
        [
            'q' => 'whatsapp radiology question',
            'a' => 'Message Beamhaven on WhatsApp or call (704) 555-0413 for slot questions.',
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

        return 'Thanks for reaching Beamhaven Radiology. We are a Charlotte outpatient radiology center. Ask about X-ray or ultrasound — or call (704) 555-0413.';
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
                        'content' => 'You are the Beamhaven Radiology assistant for a Charlotte, NC outpatient radiology center. Be concise about X-ray, ultrasound, fluoro, and DEXA. Never invent diagnoses.',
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
                            ['text' => "You are the Beamhaven Radiology assistant for a Charlotte, NC outpatient radiology center. Be concise about X-ray, ultrasound, fluoro, and DEXA. Never invent diagnoses.
{$message}"],
                        ],
                    ],
                ],
            ]);

        $response->throw();

        return (string) data_get($response->json(), 'candidates.0.content.parts.0.text', 'Unable to generate a response.');
    }
}
