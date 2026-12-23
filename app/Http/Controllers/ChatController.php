<?php

namespace App\Http\Controllers;

use Anthropic\Client;
use Anthropic\Core\Exceptions\APIConnectionException;
use Anthropic\Core\Exceptions\APIStatusException;
use Anthropic\Core\Exceptions\RateLimitException;
use App\Models\Project;
use App\Services\OpenBotWebhook;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class ChatController extends Controller
{
    private function offlineReply(): string
    {
        $email = config('chatbot.public_email');

        return "The assistant is offline right now. You can email Haythem at {$email}, chat on WhatsApp at /whatsapp, order on Fiverr at /fiverr, or use the quote form at #contact.";
    }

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

        $this->forwardLeadToOpenBot($validated['history'] ?? [], $validated['message']);

        $apiKey = config('chatbot.api_key');
        if (empty($apiKey)) {
            return response()->json(['reply' => $this->offlineReply(), 'offline' => true]);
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
            return response()->json(['reply' => $this->offlineReply(), 'offline' => true], 502);
        } catch (APIConnectionException $e) {
            Log::warning('Chatbot could not reach the API.', ['error' => $e->getMessage()]);
            return response()->json(['reply' => $this->offlineReply(), 'offline' => true], 502);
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

        return response()->json(['reply' => trim($text) !== '' ? trim($text) : $this->offlineReply()]);
    }

    /**
     * When the visitor leaves an email address or phone number, send the chat to
     * OpenBot (WhatsApp) so Haythem can follow up. Runs after the response is sent.
     */
    private function forwardLeadToOpenBot(array $history, string $message): void
    {
        $openBot = app(OpenBotWebhook::class);
        if (!$openBot->enabled()) {
            return;
        }

        $hasEmail = preg_match('/[\w.+-]+@[\w-]+(?:\.[\w-]+)+/', $message, $emailMatch);
        $hasPhone = preg_match('/\+?\d[\d\s().-]{7,}\d/', $message);
        if (!$hasEmail && !$hasPhone) {
            return;
        }

        $transcript = collect($history)
            ->map(fn (array $turn) => ($turn['role'] === 'user' ? 'Visitor: ' : 'Assistant: ') . $turn['content'])
            ->push('Visitor: ' . $message)
            ->implode("\n\n");

        dispatch(fn () => $openBot->sendContactMessage(
            'Website chat visitor',
            $hasEmail ? $emailMatch[0] : 'not given (see the chat)',
            'Lead from the website chat',
            "A visitor left contact details in the chat on haythemdev.site. Full chat:\n\n" . $transcript
        ))->afterResponse();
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
        $pricing = $this->pricingSummary();
        $caseStudies = collect(config('case_studies', []))
            ->map(fn (array $study, string $slug) => "- {$study['title']}: {$study['tagline']} Page: /case-studies/{$slug}")
            ->implode("\n");
        $email = config('chatbot.public_email');
        $platforms = collect(config('portfolio.freelance', []))
            ->filter(fn (array $platform) => !empty($platform['url']))
            ->map(fn (array $platform) => "{$platform['label']}: {$platform['url']}")
            ->implode('; ');

        return <<<PROMPT
You are the assistant on Haythem Aljane's website. Most visitors are small-business owners looking for a website or online shop; some are recruiters or other developers. Help them understand what Haythem offers, what it costs, what he has built, and how to start a project or contact him.

Answer only from the information below. If a visitor asks something it doesn't cover, such as a price for a custom project, exact availability dates, or private details, say you don't know and suggest asking Haythem directly. Never invent experience, clients, prices, numbers, or links. Never give out a phone number; for WhatsApp, always send people to /whatsapp.

Write short, friendly replies in plain text: two to four sentences, or a short list when listing several items. No markdown headings or tables. Reply in English. Haythem works with clients in English only. Speak about Haythem in the third person. When a visitor seems ready to start, point them to the quote form (#contact), WhatsApp (/whatsapp), Fiverr (/fiverr), or email ({$email}).

For questions unrelated to Haythem or his work, briefly say you're here to help with Haythem's services and work.

<profile>
{$profile}
Contact email: {$email}
Freelance platforms: {$platforms}
</profile>

<prices>
{$pricing}
</prices>

<case_studies>
{$caseStudies}
</case_studies>

<projects>
{$projects}
</projects>
PROMPT;
    }

    /**
     * The English price list from config/pricing.php, so the assistant always quotes the site's current prices.
     */
    private function pricingSummary(): string
    {
        $currency = config('pricing.currency', '€');
        $text = config('pricing.text.en', []);
        $lines = [];

        foreach (config('pricing.packages', []) as $key => $package) {
            $info = $text['packages'][$key] ?? [];
            $features = implode('; ', $info['features'] ?? []);
            $lines[] = "- " . ($info['name'] ?? $key) . ": from {$currency}{$package['price']}, {$package['days']} days delivery. "
                . ($info['desc'] ?? '') . ($features ? " Includes: {$features}." : '');
        }

        foreach (config('pricing.extras', []) as $key => $extra) {
            $info = $text['extras'][$key] ?? [];
            $per = !empty($extra['monthly']) ? ' per month' : '';
            $lines[] = "- " . ($info['name'] ?? $key) . ": from {$currency}{$extra['price']}{$per}. " . ($info['desc'] ?? '');
        }

        if (!empty($text['note'])) {
            $lines[] = $text['note'];
        }

        return implode("\n", $lines);
    }
}
