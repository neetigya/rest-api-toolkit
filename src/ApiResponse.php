<?php

declare(strict_types=1);

namespace NexusCommerce\Api;

/**
 * Build consistent JSON responses for REST APIs.
 */
final class ApiResponse
{
    /**
     * Success response with optional data.
     */
    public static function success($data = null, int $statusCode = ApiConstants::CODE_SUCCESS): string
    {
        $payload = ['success' => true];
        if ($data !== null) {
            $payload['data'] = $data;
        }
        return (string) json_encode($payload);
    }

    /**
     * Error response with message and optional code.
     */
    public static function error(string $message, int $statusCode = ApiConstants::CODE_BAD_REQUEST, $details = null): string
    {
        $payload = [
            'success' => false,
            'error' => $message,
        ];
        if ($details !== null) {
            $payload['details'] = $details;
        }
        return (string) json_encode($payload);
    }

    /**
     * List response (e.g. index endpoints): data array and optional meta.
     */
    public static function list(array $items, array $meta = []): string
    {
        $payload = [
            'success' => true,
            'data' => $items,
        ];
        if ($meta !== []) {
            $payload['meta'] = $meta;
        }
        return (string) json_encode($payload);
    }
}
