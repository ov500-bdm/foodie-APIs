<?php

namespace App\Exceptions;

use App\Http\Helpers\ApiResponse;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Throwable;

class ApiException extends Exception
{
    public function __construct(
        string $message = 'An error occurred',
        private readonly int $statusCode = 400,
        private readonly ?string $errorCode = null,
        private readonly ?array $errors = null,
        ?Throwable $previous = null,
    ) {
        parent::__construct($message, $statusCode, $previous);
    }

    public function getStatusCode(): int
    {
        return $this->statusCode;
    }

    public function getErrorCode(): ?string
    {
        return $this->errorCode;
    }

    public function getErrors(): ?array
    {
        return $this->errors;
    }

    public function render(Request $request): JsonResponse
    {
        return ApiResponse::error(
            message: $this->getMessage(),
            status: $this->statusCode,
            errorCode: $this->errorCode,
            errors: $this->errors,
        );
    }
}
