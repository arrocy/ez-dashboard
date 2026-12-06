<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Http;
use UnexpectedValueException;

class TranslateLanguage implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $timeout = 120;

    protected $lang;

    protected $batch;

    public function __construct($lang, $batch)
    {
        $this->lang = $lang;
        $this->batch = $batch;
    }

    public function handle(): void
    {
        $apiKey = config('services.google_translate.api_key');
        if (! is_string($apiKey) || trim($apiKey) === '') {
            return;
        }

        $apiKey = trim($apiKey);
        $targetLang = $this->lang;
        $filePath = base_path("lang/{$targetLang}.json");
        $parsed = File::exists($filePath) ? json_decode(File::get($filePath), true) : [];
        $translationInputs = [];

        // 1. Comprehensive list of words that often translate poorly in tech contexts
        $doNotTranslateWords = [
            'API', 'Api', 'api',
            'Paygate', 'Paygates', 'paygate', 'paygates',
            'Admin', 'admin', 'Administrator', 'administrator',
            'Database', 'database',
            'URL', 'url', 'URLs', 'urls',
            'SMS', 'sms',
            'OTP', 'otp',
            'ID', 'ids', 'IDs',
            'JSON', 'json', 'XML', 'xml',
            'Webhooks', 'webhook', 'webhooks',
            'Token', 'token', 'Tokens', 'tokens',
            'Meta', 'meta',
            'Cron', 'cron',
        ];

        foreach ($this->batch as $key => $val) {
            $placeholders = [];
            $sourceText = $val;
            $tokenCounter = 0;

            // 2. Protect specific system words first (using word boundaries to prevent partial matches)
            foreach ($doNotTranslateWords as $word) {
                // Only match whole words (e.g., 'admin' won't accidentally match inside 'administrator')
                $pattern = '/\b'.preg_quote($word, '/').'\b/';

                if (preg_match($pattern, $sourceText)) {
                    $token = "<span class=\"notranslate\">__WORD_{$tokenCounter}__</span>";
                    $placeholders[$token] = $word;
                    $sourceText = preg_replace($pattern, $token, $sourceText);
                    $tokenCounter++;
                }
            }

            // 3. Protect Laravel placeholders ({bracket} or :colon formats)
            preg_match_all('/\{[^\}]+\}|:[a-zA-Z_0-9]+/', $sourceText, $matches);
            foreach ($matches[0] as $placeholder) {
                $token = "<span class=\"notranslate\">__PARAM_{$tokenCounter}__</span>";
                $placeholders[$token] = $placeholder;
                $sourceText = str_replace($placeholder, $token, $sourceText);
                $tokenCounter++;
            }

            $translationInputs[] = [
                'key' => $key,
                'sourceText' => $sourceText,
                'placeholders' => $placeholders,
            ];
        }

        if ($translationInputs !== []) {
            foreach (array_chunk($translationInputs, 128) as $translationBatch) {
                $response = Http::acceptJson()
                    ->withHeader('X-Goog-Api-Key', $apiKey)
                    ->connectTimeout(3)
                    ->timeout(30)
                    ->post('https://translation.googleapis.com/language/translate/v2', [
                        'q' => array_column($translationBatch, 'sourceText'),
                        'source' => 'en',
                        'target' => $targetLang,
                        'format' => 'html',
                    ])
                    ->throw();

                $translations = $response->json('data.translations');
                if (! is_array($translations) || count($translations) !== count($translationBatch)) {
                    throw new UnexpectedValueException('Google Cloud Translation API returned an unexpected response.');
                }

                foreach ($translationBatch as $index => $translationInput) {
                    $translation = $translations[$index] ?? null;
                    $translated = is_array($translation) ? ($translation['translatedText'] ?? null) : null;
                    if (! is_string($translated) || $translated === '') {
                        throw new UnexpectedValueException('Google Cloud Translation API returned no translated text.');
                    }

                    $translated = html_entity_decode($translated, ENT_QUOTES | ENT_HTML5, 'UTF-8');
                    foreach ($translationInput['placeholders'] as $token => $originalValue) {
                        $translated = str_replace($token, $originalValue, $translated);
                        $translated = str_replace(str_replace('"', "'", $token), $originalValue, $translated);
                    }

                    $parsed[$translationInput['key']] = trim($translated);
                }
            }
        }

        ksort($parsed, SORT_NATURAL | SORT_FLAG_CASE);
        File::put($filePath, json_encode($parsed, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));
    }
}
