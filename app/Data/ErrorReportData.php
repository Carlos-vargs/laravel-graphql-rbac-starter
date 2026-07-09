<?php

namespace App\Data;

use Illuminate\Http\Request;
use Throwable;

class ErrorReportData
{
    public function __construct(
        public readonly string $application,
        public readonly string $environment,
        public readonly string $exceptionClass,
        public readonly string $message,
        public readonly string $file,
        public readonly int $line,
        public readonly ?string $method,
        public readonly ?string $url,
        public readonly ?int $userId,
        public readonly ?string $userEmail,
        public readonly ?string $graphqlOperationName,
        public readonly string $timestamp,
    ) {}

    public static function fromThrowable(Throwable $throwable, ?Request $request = null): self
    {
        $user = $request?->user();

        return new self(
            application: config('app.name'),
            environment: app()->environment(),
            exceptionClass: $throwable::class,
            message: $throwable->getMessage(),
            file: $throwable->getFile(),
            line: $throwable->getLine(),
            method: $request?->method(),
            url: $request?->fullUrl(),
            userId: $user?->id,
            userEmail: $user?->email,
            graphqlOperationName: is_string($request?->input('operationName')) ? $request->input('operationName') : null,
            timestamp: now()->toIso8601String(),
        );
    }

    /** @return array<string, mixed> */
    public function toArray(): array
    {
        return [
            'application' => $this->application,
            'environment' => $this->environment,
            'exception_class' => $this->exceptionClass,
            'message' => $this->message,
            'file' => $this->file,
            'line' => $this->line,
            'request_method' => $this->method,
            'request_url' => $this->url,
            'user_id' => $this->userId,
            'user_email' => $this->userEmail,
            'graphql_operation_name' => $this->graphqlOperationName,
            'timestamp' => $this->timestamp,
        ];
    }

    public function fingerprint(): string
    {
        return sha1(implode('|', [$this->exceptionClass, $this->message, $this->file, $this->line]));
    }
}
