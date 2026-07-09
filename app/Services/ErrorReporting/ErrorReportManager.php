<?php

namespace App\Services\ErrorReporting;

use App\Contracts\ErrorReporterInterface;
use App\Data\ErrorReportData;
use App\Services\ErrorReporting\Reporters\NullErrorReporter;
use App\Services\ErrorReporting\Reporters\SlackErrorReporter;
use App\Services\ErrorReporting\Reporters\TelegramErrorReporter;
use GraphQL\Error\Error as GraphQLError;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\Exceptions\ThrottleRequestsException;
use Illuminate\Support\Facades\Cache;
use Illuminate\Validation\ValidationException;
use Nuwave\Lighthouse\Exceptions\AuthenticationException as LighthouseAuthenticationException;
use Nuwave\Lighthouse\Exceptions\AuthorizationException as LighthouseAuthorizationException;
use Nuwave\Lighthouse\Exceptions\RateLimitException;
use Nuwave\Lighthouse\Exceptions\ValidationException as LighthouseValidationException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Throwable;

class ErrorReportManager
{
    public function report(Throwable $throwable): void
    {
        if ($this->shouldIgnore($throwable)) {
            return;
        }

        $report = ErrorReportData::fromThrowable($throwable, request());

        if ($this->isThrottled($report)) {
            return;
        }

        $this->driver()->report($report);
    }

    public function driver(): ErrorReporterInterface
    {
        if (! config('error-reporter.enabled')) {
            return new NullErrorReporter;
        }

        $options = config('error-reporter.options', []);

        return match (config('error-reporter.driver')) {
            'slack' => $this->hasSlackOptions($options) ? new SlackErrorReporter($options) : new NullErrorReporter,
            'telegram' => $this->hasTelegramOptions($options) ? new TelegramErrorReporter($options) : new NullErrorReporter,
            default => new NullErrorReporter,
        };
    }

    public function shouldIgnore(Throwable $throwable): bool
    {
        if ($throwable instanceof GraphQLError) {
            $previous = $throwable->getPrevious();

            return $previous === null || $this->shouldIgnore($previous);
        }

        return $throwable instanceof ValidationException
            || $throwable instanceof AuthenticationException
            || $throwable instanceof AuthorizationException
            || $throwable instanceof LighthouseAuthenticationException
            || $throwable instanceof LighthouseAuthorizationException
            || $throwable instanceof LighthouseValidationException
            || $throwable instanceof RateLimitException
            || $throwable instanceof ModelNotFoundException
            || $throwable instanceof NotFoundHttpException
            || $throwable instanceof ThrottleRequestsException;
    }

    public function isThrottled(ErrorReportData $report): bool
    {
        $seconds = (int) config('error-reporter.throttle_seconds', 300);

        if ($seconds <= 0) {
            return false;
        }

        $key = 'error-report:'.$report->fingerprint();

        if (Cache::has($key)) {
            return true;
        }

        Cache::put($key, true, $seconds);

        return false;
    }

    /** @param array<string, mixed> $options */
    private function hasSlackOptions(array $options): bool
    {
        return is_string($options['webhook_url'] ?? null) && $options['webhook_url'] !== '';
    }

    /** @param array<string, mixed> $options */
    private function hasTelegramOptions(array $options): bool
    {
        return is_string($options['bot_token'] ?? null)
            && $options['bot_token'] !== ''
            && is_string($options['chat_id'] ?? null)
            && $options['chat_id'] !== '';
    }
}
