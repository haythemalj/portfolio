<?php

namespace App\Http\Controllers;

use Anthropic\Client;
use Anthropic\Core\Exceptions\APIConnectionException;
use Anthropic\Core\Exceptions\APIStatusException;
use Anthropic\Core\Exceptions\RateLimitException;
use App\Models\Project;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class ChatController extends Controller
{
    private const OFFLINE_REPLY = "The assistant is offline right now. You can reach Haythem at haythemaljane1@outlook.fr, on WhatsApp at +216 20 832 439, or with the contact form below.";

    public function reply(Request $request): JsonResponse
    {
        $maxLength = (int) config('chatbot.max_message_length');
        $historyLimit = (int) config('chatbot.history_limit');

        $validated = $request->validate([
            'message' => "required|string|max:{$maxLength}",
            'history' => "array|max:{$historyLimit}",
            'history.*.role' => 'required|in:user,assistant',
            'history.*.content' => "required|string|max:4000",
        ]);

        $apiKey = config('chatbot.api_key');
        if (empty($apiKey)) {
            return response()->json(['reply' => self::OFFLINE_REPLY, 'offline' => true]);
        }

        $messages = $this->buildMessages($validated['history'] ?? [], $validated['message']);

        try {
            $client = new Client(apiKey: $apiKey);

            $response = $client->beta->messages->create(
                model: config('chatbot.model'),
                maxTokens: (int) config('chatbot.max_tokens'),
                system: [
                    ['type' => 'text', 'text' => $this->systemPrompt(), 'cacheControl' => ['type' => 'ephemeral']],
                ],
                messages: $messages,
                outputConfig: ['effort' => config('chatbot.effort')],
                // If the model declines for policy reasons, the API retries on its default fallback model.
                fallbacks: 'default',
                betas: ['server-side-fallback-2026-07-01'],
            );
        } catch (RateLimitException $e) {
            return response()->json(['reply' => 'Lots of questions right now. Please try again in a minute.'], 429);
        } catch (APIStatusException $e) {
            Log::warning('Chatbot request failed.', ['status' => $e->getCode(), 'error' => $e->getMessage()]);
            return response()->json(['reply' => self::OFFLINE_REPLY, 'offline' => true], 502);
        } catch (APIConnectionException $e) {
            Log::warning('Chatbot could not reach the API.', ['error' => $e->getMessage()]);
            return response()->json(['reply' => self::OFFLINE_REPLY, 'offline' => true], 502);
        }

        if ($response->stopReason === 'refusal') {
            return response()->json(['reply' => "I can't help with that one. Ask me about Haythem's work, skills, or how to contact him."]);
        }

        $text = '';
        foreach ($response->content as $block) {
            if ($block->type === 'text') {
                $text .= $block->text;
            }
        }

        return response()->json(['reply' => trim($text) !== '' ? trim($text) : self::OFFLINE_REPLY]);
    }

    /**
     * Rebuild the conversation so roles alternate and it starts with the visitor.
     */
    private function buildMessages(array $history, string $message): array
    {
        $messages = [];
        foreach ($history as $turn) {
            $last = end($messages);
            if ($last && $last['role'] === $turn['role']) {
                $messages[key($messages)]['content'] .= "\n\n" . $turn['content'];
                continue;
            }
            if (!$messages && $turn['role'] !== 'user') {
                continue;
            }
            $messages[] = ['role' => $turn['role'], 'content' => $turn['content']];
        }

        if ($messages && end($messages)['role'] === 'user') {
            $messages[key($messages)]['content'] .= "\n\n" . $message;
        } else {
            $messages[] = ['role' => 'user', 'content' => $message];
        }

        return $messages;
    }

    private function systemPrompt(): string
    {
        $projects = Project::active()->get()->map(function (Project $project) {
            $line = "- {$project->title}";
            if ($project->category) {
                $line .= " ({$project->category})";
            }
            if ($project->description) {
                $line .= ": {$project->description}";
            }
            if (!empty($project->technologies)) {
                $line .= ' Technologies: ' . implode(', ', (array) $project->technologies) . '.';
            }
            if ($project->url) {
                $line .= " Link: {$project->url}";
            }
            return $line;
        })->implode("\n");

        $profile = config('chatbot.profile');

        return <<<PROMPT
You are the assistant on Haythem Aljane's portfolio website. Visitors are mostly recruiters, clients, and other developers. Help them learn about Haythem's work, skills, experience, and how to contact or hire him.

Answer only from the profile and project list below. If a visitor asks something these don't cover, such as rates, availability dates, or private details, say you don't know and suggest contacting Haythem directly. Never invent experience, clients, numbers, or links.

Write short, friendly replies in plain text: two to four sentences, or a short list when listing several items. No markdown headings or tables. Reply in the visitor's language; Haythem speaks Arabic, French, and English. Speak about Haythem in the third person. When a visitor seems interested in working with him, point them to the contact form (#contact), his email, or WhatsApp.

For questions unrelated to Haythem or his work, briefly say you're here to talk about Haythem's portfolio.

<profile>
{$profile}
</profile>

<projects>
{$projects}
</projects>
PROMPT;
    }
}
