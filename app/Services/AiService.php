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
            'q' => 'joint replacement hip knee',
            'a' => 'Jointmere schedules hip and knee replacements with implant lot checks and prehab classes. Ask about consult availability.',
        ],
        [
            'q' => 'spine surgery decompression fusion',
            'a' => 'Spine pathways include instrumentation kit verification and overnight bed planning.',
        ],
        [
            'q' => 'sports medicine acl shoulder',
            'a' => 'Sports surgery cases include return-to-play milestones shared with outpatient rehab.',
        ],
        [
            'q' => 'fracture care urgent ortho',
            'a' => 'Fracture encounters log injury details and DME needs — call for urgent ortho guidance during clinic hours.',
        ],
        [
            'q' => 'physical therapy rehab schedule',
            'a' => 'PT visits update milestones on the same case board as surgery.',
        ],
        [
            'q' => 'scottsdale phoenix tempe service',
            'a' => 'Jointmere serves Scottsdale, Phoenix, Tempe, and East Valley AZ.',
        ],
        [
            'q' => 'cost price insurance estimate',
            'a' => 'Estimates depend on procedure and coverage. Ask billing for self-pay or insurance guidance.',
        ],
        [
            'q' => 'whatsapp ortho question',
            'a' => 'Message Jointmere on WhatsApp or call (480) 555-0411 for scheduling questions.',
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

        return 'Thanks for reaching Jointmere Orthopedic Hospital. We are a Scottsdale specialty ortho hospital for joints, spine, sports, and rehab. Ask about consults — or call (480) 555-0411.';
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
                        'content' => 'You are the Jointmere Orthopedic Hospital assistant for a Scottsdale, AZ specialty orthopedic hospital. Be concise about joints, spine, sports surgery, and rehab scheduling. Never invent diagnoses or prescribe — redirect true emergencies to 911.',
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
                            ['text' => "You are the Jointmere Orthopedic Hospital assistant for a Scottsdale, AZ specialty orthopedic hospital. Be concise about joints, spine, sports surgery, and rehab scheduling. Never invent diagnoses or prescribe — redirect true emergencies to 911.
{$message}"],
                        ],
                    ],
                ],
            ]);

        $response->throw();

        return (string) data_get($response->json(), 'candidates.0.content.parts.0.text', 'Unable to generate a response.');
    }
}
