<?php

namespace App\Lib;

use App\Constants\Status;
use App\Models\ChatConversation;
use App\Models\Organization;
use App\Models\User;
use Illuminate\Support\Facades\Http;

class AiAutoReply
{
    public static function handleFromEvent(string $sender, mixed $message, string $visitorUID, int $organizationId): void
    {
        if ($sender !== 'visitor') {
            return;
        }

        if (!is_object($message) || ($message->send_by ?? null) !== 'visitor') {
            return;
        }

        $visitorMessage = trim((string) ($message->message ?? ''));
        if ($visitorMessage === '') {
            return;
        }

        $organization = Organization::with([
            'pricingPlan',
            'informations' => function ($query) {
                $query->active()->orderBy('id');
            },
        ])->find($organizationId);

        if (!$organization || !$organization->pricingPlan) {
            return;
        }

        if (!$organization->pricingPlan->ai_auto_replay || !$organization->ai_auto_replay) {
            return;
        }

        if ((int) $organization->ai_auto_replay_credit === 0) {
            return;
        }

        $hasOnlineUser = User::where('organization_id', $organizationId)
            ->where('online_status', Status::YES)
            ->exists();

        if ($hasOnlineUser) {
            return;
        }

        $prompt = self::buildPrompt($visitorMessage, $organization);
        $response = self::askAi($prompt);

        if (!$response || $response->failed()) {
            return;
        }

        $aiMessage = self::extractAiMessage($response);
        if ($aiMessage === '') {
            return;
        }

        $tokenCount = self::extractTokenCount($response);

        if ((int) $organization->ai_auto_replay_credit !== -1) {
            $organization->ai_auto_replay_credit = max(0, (int) $organization->ai_auto_replay_credit - $tokenCount);
            $organization->save();
        }

        $autoReply = new ChatConversation();
        $autoReply->organization_id = $organizationId;
        $autoReply->chat_id = (int) ($message->chat_id ?? 0);
        $autoReply->user_id = 0;
        $autoReply->send_by = 'system';
        $autoReply->seen = Status::NO;
        $autoReply->show_to_visitor = Status::YES;
        $autoReply->message = $aiMessage;
        $autoReply->activity_info = ['type' => 'ai_auto_reply'];
        $autoReply->save();

        $autoReply->load('chat', 'user:id,firstname,lastname,image', 'chat.visitor');
        sendMessage($visitorUID, 0, $autoReply, $organizationId, 'admin');
    }

    private static function buildPrompt(string $visitorMessage, Organization $organization): string
    {
        $contextLines = [];
        foreach ($organization->informations as $info) {
            $content  = trim((string) ($info->content ?? ''));

            if ($content !== '') {
                $contextLines[] = "{$content}";
            }
        }

        $organizationContext = $contextLines
            ? implode("\n", $contextLines)
            : '- No additional organization information provided.';

        return "You are a professional customer support agent.\n"
            . "Always respond politely and briefly.\n"
            . "Do not mention subject.\n"
            . "Do not mention name.\n"
            . "Always keep the reply concise and to the point.\n\n"
            . "Use the organization information below as primary context:\n"
            . "{$organizationContext}\n\n"
            . "Write a short professional reply to this customer message:\n"
            . "\"{$visitorMessage}\"";
    }

    private static function askAi(string $prompt): mixed
    {
        $aiProvider = gs('ai_provider') ?: 'gemini';
        $openAiModel = gs('openai_model') ?: 'gpt-4.1-mini';

        try {
            if ($aiProvider === 'openai') {
                return Http::withToken(gs('openai_api_key'))
                    ->withHeaders([
                        'Content-Type' => 'application/json',
                    ])
                    ->connectTimeout(15)
                    ->timeout(30)
                    ->retry(2, 1000)
                    ->post('https://api.openai.com/v1/chat/completions', [
                        'model' => $openAiModel,
                        'messages' => [
                            [
                                'role' => 'user',
                                'content' => $prompt,
                            ],
                        ],
                    ]);
            }

            return Http::withHeaders([
                'x-goog-api-key' => gs('gemini_api_key'),
                'Content-Type'   => 'application/json',
            ])
                ->connectTimeout(15)
                ->timeout(30)
                ->retry(2, 1000)
                ->post('https://generativelanguage.googleapis.com/v1beta/models/gemini-3-pro-preview:generateContent', [
                    'contents' => [
                        [
                            'role'  => 'user',
                            'parts' => [
                                ['text' => $prompt],
                            ],
                        ],
                    ],
                ]);
        } catch (\Throwable $th) {
            return null;
        }
    }

    private static function extractAiMessage(mixed $response): string
    {
        $aiProvider = gs('ai_provider') ?: 'gemini';
        if ($aiProvider === 'openai') {
            return trim((string) data_get($response->json(), 'choices.0.message.content', ''));
        }
        return trim((string) data_get($response->json(), 'candidates.0.content.parts.0.text', ''));
    }

    private static function extractTokenCount(mixed $response): int
    {
        $aiProvider = gs('ai_provider') ?: 'gemini';
        if ($aiProvider === 'openai') {
            return (int) data_get($response->json(), 'usage.total_tokens', 0);
        }
        return (int) data_get($response->json(), 'usageMetadata.totalTokenCount', 0);
    }
}
