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
            'q' => 'multi-generational family retreat operator bend kin cabin lodging',
            'a' => 'Gatherfold runs intake briefs, kin-match desks, family itinerary stacks, cabin lodging logistics, circle packet routing, and retreat-week support for Bend guests.',
        ],
        [
            'q' => 'intake brief kin cabin circle',
            'a' => 'Gatherfold stores kin windows and the first cabin hold with the brief.',
        ],
        [
            'q' => 'kin match desk consult kin notes',
            'a' => 'Match jobs publish consult times and kin notes.',
        ],
        [
            'q' => 'family itinerary protocol schedule backup',
            'a' => 'Family jobs store protocol notes and schedule backups.',
        ],
        [
            'q' => 'bend sisters redmond deschutes service area',
            'a' => 'We serve Bend, Central Oregon, and U.S. multi-generational family retreat corridors.',
        ],
        [
            'q' => 'cost price multi-gen family retreat estimate',
            'a' => 'Fees depend on nights and kin depth. Gatherfold quotes after the intake.',
        ],
        [
            'q' => 'whatsapp gatherfold retreat status',
            'a' => 'Message Gatherfold on WhatsApp or call (541) 555-7503 for stay status.',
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
            'blog' => "Write a concise blog post outline and intro for a multi-generational family retreat operator about: {$prompt}",
            'description' => "Write a compelling service description for a multi-generational family retreat operator: {$prompt}",
            'automation' => "Suggest 5 practical AI automations for a multi-generational family retreat operator ERP related to: {$prompt}",
            'troubleshoot' => "Troubleshoot this multi-generational family retreat operator operations issue with clear steps: {$prompt}",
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

        return 'Thanks for reaching Gatherfold Kin Lodge. We plan Bend multi-generational family retreats and cabin lodging. Ask about planning - or call (541) 555-7503.';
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
                        'content' => 'You are the Gatherfold Kin Lodge assistant for a Bend, OR multi-generational family retreat operator. Be concise about intakes, cabin lodging, and kin maps. Never invent medical outcomes, therapy guarantees, or legal advice.',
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
                            ['text' => "You are the Gatherfold Kin Lodge assistant for a Bend, OR multi-generational family retreat operator. Be concise about intakes, cabin lodging, and kin maps. Never invent medical outcomes, therapy guarantees, or legal advice.
{$message}"],
                        ],
                    ],
                ],
            ]);

        $response->throw();

        return (string) data_get($response->json(), 'candidates.0.content.parts.0.text', 'Unable to generate a response.');
    }
}
