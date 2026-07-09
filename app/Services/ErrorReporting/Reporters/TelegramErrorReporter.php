<?php

namespace App\Services\ErrorReporting\Reporters;

use App\Contracts\ErrorReporterInterface;
use App\Data\ErrorReportData;
use Illuminate\Support\Facades\Http;
use Throwable;

class TelegramErrorReporter implements ErrorReporterInterface
{
    /** @param array{bot_token?:string,chat_id?:string} $options */
    public function __construct(private readonly array $options) {}

    public function report(ErrorReportData $report): void
    {
        $botToken = $this->options['bot_token'] ?? null;
        $chatId = $this->options['chat_id'] ?? null;

        if (! is_string($botToken) || $botToken === '' || ! is_string($chatId) || $chatId === '') {
            return;
        }

        try {
            Http::timeout(5)->post("https://api.telegram.org/bot{$botToken}/sendMessage", [
                'chat_id' => $chatId,
                'text' => json_encode($report->toArray(), JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES),
            ]);
        } catch (Throwable) {
            //
        }
    }
}
