<?php

use Illuminate\Foundation\Application;
use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

$publicDir = realpath(__DIR__.'/../public');
$uriPath = rawurldecode(parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/');

if (in_array($_SERVER['REQUEST_METHOD'] ?? 'GET', ['GET', 'HEAD'], true) && $publicDir !== false) {
    $candidate = realpath($publicDir.$uriPath);

    if (
        $candidate !== false
        && str_starts_with($candidate, $publicDir.DIRECTORY_SEPARATOR)
        && is_file($candidate)
        && ! str_ends_with(strtolower($candidate), '.php')
    ) {
        return false;
    }
}

$currentPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
if ($currentPath === '/api/index.php' || $currentPath === '' || $currentPath === false) {
    $candidateHeaders = [
        'HTTP_X_ORIGINAL_URI',
        'HTTP_X_REWRITE_URL',
        'HTTP_X_VERCEL_ORIGINAL_PATH',
        'HTTP_X_VERCEL_ORIGINAL_PATHNAME',
        'HTTP_X_MATCHED_PATH',
        'HTTP_X_FORWARDED_URI',
    ];

    foreach ($candidateHeaders as $header) {
        $original = $_SERVER[$header] ?? null;
        if (! is_string($original) || $original === '') {
            continue;
        }

        $originalPath = parse_url($original, PHP_URL_PATH);
        if (! is_string($originalPath) || $originalPath === '' || str_starts_with($originalPath, '/api/index.php')) {
            continue;
        }

        $query = parse_url($original, PHP_URL_QUERY);
        if (! is_string($query) || $query === '') {
            $query = (string) ($_SERVER['QUERY_STRING'] ?? '');
        }

        $_SERVER['REQUEST_URI'] = $originalPath.($query !== '' ? '?'.$query : '');
        break;
    }
}

require __DIR__.'/../vendor/autoload.php';

/** @var Application $app */
$app = require_once __DIR__.'/../bootstrap/app.php';

$isServerless = (bool) ($_ENV['VERCEL'] ?? $_SERVER['VERCEL'] ?? getenv('VERCEL') ?: false);

if ($isServerless || PHP_SAPI === 'cli-server') {
    $tempStorage = rtrim(sys_get_temp_dir(), '/\\').'/laravel-storage';
    foreach ([
        'app/private',
        'framework/cache/data',
        'framework/sessions',
        'framework/views',
        'logs',
    ] as $directory) {
        $path = $tempStorage.'/'.$directory;
        if (! is_dir($path)) {
            mkdir($path, 0755, true);
        }
    }

    $app->useStoragePath($tempStorage);
}

$app->handleRequest(Request::capture());
