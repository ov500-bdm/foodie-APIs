<?php

namespace App\Http\Helpers;

use Illuminate\Http\JsonResponse;

class ApiResponse
{
    /**
     * Success response.
     */
    public static function success(
        mixed $data = null,
        string $message = null,
        int $status = 200,
        array $pagination = null,
    ): JsonResponse {
        $response = [
            'success' => true,
            'data'    => $data,
        ];

        if ($message !== null) {
            $response['message'] = $message;
        }

        if ($pagination !== null) {
            $response['pagination'] = $pagination;
        }

        return response()->json($response, $status);
    }

    /**
     * Paginated success response.
     */
    public static function paginated(
        mixed $data,
        int $page,
        int $limit,
        int $total,
        string $message = null,
    ): JsonResponse {
        return static::success(
            data: $data,
            message: $message,
            pagination: [
                'page'    => $page,
                'limit'   => $limit,
                'total'   => $total,
                'hasMore' => ($page * $limit) < $total,
            ],
        );
    }

    /**
     * Error response.
     */
    public static function error(
        string $message = 'Something went wrong',
        int $status = 400,
        string $errorCode = null,
        array $errors = null,
    ): JsonResponse {
        $response = [
            'success' => false,
            'data'    => null,
            'message' => $message,
        ];

        if ($errorCode !== null) {
            $response['errorCode'] = $errorCode;
        }

        if ($errors !== null) {
            $response['errors'] = $errors;
        }

        return response()->json($response, $status);
    }

    /**
     * Validation error response.
     */
    public static function validationError(array $errors, string $message = 'Validation failed'): JsonResponse
    {
        $formatted = [];
        foreach ($errors as $field => $messages) {
            foreach ((array) $messages as $msg) {
                $formatted[] = ['field' => $field, 'message' => $msg];
            }
        }

        return static::error(
            message: $message,
            status: 422,
            errorCode: 'VALIDATION_ERROR',
            errors: $formatted,
        );
    }
}
