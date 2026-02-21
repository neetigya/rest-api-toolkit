# REST API Toolkit (PHP)

Lightweight utilities for building REST APIs in PHP: consistent JSON responses, HTTP status constants, optional AES encryption for payloads, and field normalization for API output.

## Features

- **ApiResponse** – Build success/error/list JSON with a standard shape
- **ApiConstants** – HTTP status codes (200, 400, 401, 404, 422, 500)
- **FieldNormalizer** – Normalize record arrays (dates → null when invalid, IDs → int, Y/N → boolean)
- **AES256** – Encrypt/decrypt strings (e.g. for tokens or sensitive payloads); passphrase from config only

No framework lock-in. Suitable for any PHP API (vanilla, Laravel, Slim, etc.).

## Requirements

- PHP 7.4+
- ext-json, ext-openssl

## Installation

```bash
composer require neetigya/rest-api-toolkit
```

## Usage

### JSON responses

```php
use NexusCommerce\Api\ApiResponse;
use NexusCommerce\Api\ApiConstants;

// Success with data
$json = ApiResponse::success(['id' => 1, 'name' => 'Item']);
// {"success":true,"data":{"id":1,"name":"Item"}}

// Error
$json = ApiResponse::error('Validation failed', ApiConstants::CODE_BAD_REQUEST);

// List with meta
$json = ApiResponse::list($items, ['total' => 100]);
```

### Status constants

```php
use NexusCommerce\Api\ApiConstants;

http_response_code(ApiConstants::CODE_SUCCESS);
http_response_code(ApiConstants::CODE_UNAUTHORIZED);
```

### Field normalizer

```php
use NexusCommerce\Api\FieldNormalizer;

$normalizer = new FieldNormalizer(
    [],  // extra date fields
    ['UserId', 'OrderId'],  // ID fields → int
    ['IsActive', 'IsVerified']  // Y/N → bool
);
$rows = $normalizer->normalizeRows($dbRows);
```

### AES encryption (passphrase from config only)

```php
use NexusCommerce\Api\AES256;

$passphrase = getenv('API_ENCRYPTION_KEY') ?: '';
$encrypted = AES256::encrypt('sensitive payload', $passphrase);
$decrypted = AES256::decrypt($encrypted, $passphrase);
```

Never hardcode the passphrase; use environment or config.

## License

This project is licensed under the MIT License. See [LICENSE](LICENSE) for the full text.
