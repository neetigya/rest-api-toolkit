<?php

/**
 * Example: Building API responses and normalizing fields.
 */

require_once __DIR__ . '/../vendor/autoload.php';

use NexusCommerce\Api\ApiResponse;
use NexusCommerce\Api\ApiConstants;
use NexusCommerce\Api\FieldNormalizer;

// Response examples
echo ApiResponse::success(['id' => 1]) . "\n";
echo ApiResponse::error('Not found', ApiConstants::CODE_NOT_FOUND) . "\n";
echo ApiResponse::list([['id' => 1], ['id' => 2]], ['total' => 2]) . "\n";

// Field normalizer: mock DB rows
$rows = [
    ['UserId' => '42', 'StartDate' => '2024-01-01', 'IsActive' => 'Y'],
    ['UserId' => '99', 'StartDate' => '0000-00-00', 'IsActive' => 'N'],
];
$normalizer = new FieldNormalizer([], ['UserId'], ['IsActive']);
$normalized = $normalizer->normalizeRows($rows);
print_r($normalized);
