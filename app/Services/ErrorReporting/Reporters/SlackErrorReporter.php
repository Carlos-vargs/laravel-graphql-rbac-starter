<?php

namespace App\Services\ErrorReporting\Reporters;

use App\Contracts\ErrorReporterInterface;
use App\Data\ErrorReportData;
use Illuminate\Support\Facades\Http;
use Throwable;

class SlackErrorReporter implements ErrorReporterInterface
{
    /** @param array{webhook_url?:string,channel?:string} $options */
    public function __construct(private readonly array $options) {}

    public function report(ErrorReportData $report): void
    {
        $webhookUrl = $this->options['webhook_url'] ?? null;

        if (! is_string($webhookUrl) || $webhookUrl === '') {
            return;
        }

        try {
            Http::timeout(5)->post($webhookUrl, array_filter([
                'channel' => $this->options['channel'] ?? null,
                'text' => sprintf('[%s] %s: %s', $report->environment, $report->exceptionClass, $report->message),
                'blocks' => [[
                    'type' => 'section',
                    'text' => [
                        'type' => 'mrkdwn',
                        'text' => '```'.json_encode($report->toArray(), JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES).'```',
                    ],
                ]],
            ]));
        } catch (Throwable) {
            //
        }
    }
}
