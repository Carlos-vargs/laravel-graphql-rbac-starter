<?php

namespace Tests\Unit;

use App\Data\ErrorReportData;
use App\Services\ErrorReporting\ErrorReportManager;
use App\Services\ErrorReporting\Reporters\NullErrorReporter;
use App\Services\ErrorReporting\Reporters\SlackErrorReporter;
use App\Services\ErrorReporting\Reporters\TelegramErrorReporter;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Illuminate\Validation\ValidationException;
use RuntimeException;
use Tests\TestCase;

class ErrorReportManagerTest extends TestCase
{
    use RefreshDatabase;

    public function test_error_reporter_uses_null_reporter_when_disabled(): void
    {
        config()->set('error-reporter.enabled', false);

        $this->assertInstanceOf(NullErrorReporter::class, app(ErrorReportManager::class)->driver());
    }

    public function test_error_reporter_resolves_slack_reporter_when_driver_is_slack(): void
    {
        config()->set('error-reporter.enabled', true);
        config()->set('error-reporter.driver', 'slack');
        config()->set('error-reporter.options', ['webhook_url' => 'https://hooks.slack.com/services/test']);

        $this->assertInstanceOf(SlackErrorReporter::class, app(ErrorReportManager::class)->driver());
    }

    public function test_error_reporter_resolves_telegram_reporter_when_driver_is_telegram(): void
    {
        config()->set('error-reporter.enabled', true);
        config()->set('error-reporter.driver', 'telegram');
        config()->set('error-reporter.options', ['bot_token' => 'token', 'chat_id' => '123']);

        $this->assertInstanceOf(TelegramErrorReporter::class, app(ErrorReportManager::class)->driver());
    }

    public function test_error_reporter_does_not_expose_sensitive_request_values(): void
    {
        request()->headers->set('authorization', 'Bearer secret-token');
        request()->headers->set('cookie', 'secret-cookie');
        request()->merge(['password' => 'secret-password', 'token' => 'secret-token']);

        $payload = ErrorReportData::fromThrowable(new RuntimeException('Failure'), request())->toArray();

        $this->assertArrayNotHasKey('authorization', $payload);
        $this->assertArrayNotHasKey('cookie', $payload);
        $this->assertArrayNotHasKey('password', $payload);
        $this->assertArrayNotHasKey('token', $payload);
    }

    public function test_ignored_exceptions_are_not_reported(): void
    {
        $manager = app(ErrorReportManager::class);

        $this->assertTrue($manager->shouldIgnore(ValidationException::withMessages(['email' => ['Invalid']])));
        $this->assertTrue($manager->shouldIgnore(new AuthenticationException));
        $this->assertFalse($manager->shouldIgnore(new RuntimeException('Unexpected')));
    }

    public function test_repeated_errors_are_throttled_or_deduplicated(): void
    {
        Cache::flush();
        config()->set('error-reporter.throttle_seconds', 300);

        $manager = app(ErrorReportManager::class);
        $report = ErrorReportData::fromThrowable(new RuntimeException('Repeated'));

        $this->assertFalse($manager->isThrottled($report));
        $this->assertTrue($manager->isThrottled($report));
    }
}
