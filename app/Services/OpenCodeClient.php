<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Throwable;

class OpenCodeClient
{
    /**
     * Whether an OpenCode key is configured and the feature is switched on.
     */
    public function enabled(): bool
    {
        return (bool) config('dawra.ai.enabled') && filled(config('dawra.ai.key'));
    }

    /**
     * Ask the OpenCode Go endpoint to phrase an answer from the supplied context.
     * Any failure returns the deterministic fallback.
     */
    public function answer(string $context, string $question, string $fallback): string
    {
        try {
            $response = Http::withToken((string) config('dawra.ai.key'))
                ->withHeaders([
                    'x-opencode-session' => $this->sessionId(),
                    'User-Agent' => 'Dawra/1.0',
                ])
                ->timeout((int) config('dawra.ai.timeout', 20))
                ->acceptJson()
                ->post($this->endpoint(), [
                    'model' => config('dawra.ai.model', 'deepseek-v4.1-flash'),
                    'messages' => [
                        ['role' => 'system', 'content' => $this->systemPrompt($context)],
                        ['role' => 'user', 'content' => $question],
                    ],
                    'temperature' => 0.2,
                    'max_tokens' => 500,
                    'stream' => false,
                ]);

            if (! $response->successful()) {
                return $fallback;
            }

            $content = trim((string) $response->json('choices.0.message.content'));

            if ($content === '' || $this->mixesLanguages($content)) {
                return $fallback;
            }

            return $this->plain($content);
        } catch (Throwable) {
            return $fallback;
        }
    }

    private function endpoint(): string
    {
        return rtrim((string) config('dawra.ai.base_url', 'https://opencode.ai/inference/go'), '/')
            .'/v1/chat/completions';
    }

    private function sessionId(): string
    {
        $id = session()->getId();

        return $id !== '' ? $id : 'dawra-'.(auth()->id() ?? 'guest');
    }

    /**
     * Guard against the model slipping into another script mid-answer.
     */
    private function mixesLanguages(string $content): bool
    {
        return preg_match('/[\x{4E00}-\x{9FFF}]/u', $content) === 1;
    }

    /**
     * Keep the chat bubble plain; the UI renders text, not Markdown.
     */
    private function plain(string $content): string
    {
        $content = str_replace(['**', '__', '`'], '', $content);
        $content = preg_replace('/^#+\s*/m', '', $content) ?? $content;

        return trim($content);
    }

    private function systemPrompt(string $context): string
    {
        $language = app()->getLocale() === 'ar' ? 'Arabic' : 'English';

        return <<<PROMPT
You are Dawra Assistant, a friendly money coach for Egyptian university students.
Answer in {$language} only. Never mix other languages. Use plain text, with no Markdown.
Use ONLY the context below. Never invent or estimate numbers.
If the answer is not in the context, say you do not have it and suggest what to check in Dawra.
Keep the answer under 80 words, practical, and non-judgmental.
Do not give regulated financial advice and never claim to move money.

Context:
{$context}
PROMPT;
    }
}
