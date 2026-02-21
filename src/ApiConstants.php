<?php

declare(strict_types=1);

namespace NexusCommerce\Api;

/**
 * Common HTTP status codes for REST API responses.
 */
final class ApiConstants
{
    public const CODE_SUCCESS = 200;
    public const CODE_CREATED = 201;
    public const CODE_BAD_REQUEST = 400;
    public const CODE_UNAUTHORIZED = 401;
    public const CODE_FORBIDDEN = 403;
    public const CODE_NOT_FOUND = 404;
    public const CODE_UNPROCESSABLE = 422;
    public const CODE_SERVER_ERROR = 500;
}
