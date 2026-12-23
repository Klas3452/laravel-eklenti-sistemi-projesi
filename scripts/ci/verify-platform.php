<?php

declare(strict_types=1);
use Composer\InstalledVersions;

$root = dirname(__DIR__, 2);
$composerPath = $root.DIRECTORY_SEPARATOR.'composer.json';
$lockPath = $root.DIRECTORY_SEPARATOR.'composer.lock';
$autoloadPath = $root.DIRECTORY_SEPARATOR.'vendor'.DIRECTORY_SEPARATOR.'autoload.php';
$errors = [];

if (PHP_VERSION_ID < 80300) {
    $errors[] = 'PHP runtime must be 8.3 or newer; found '.PHP_VERSION.'.';
}

if (! is_file($composerPath)) {
    $errors[] = 'composer.json is missing.';
}

if (! is_file($lockPath)) {
    $errors[] = 'composer.lock is missing.';
}

$composer = is_file($composerPath)
    ? json_decode((string) file_get_contents($composerPath), true)
    : null;
$lock = is_file($lockPath)
    ? json_decode((string) file_get_contents($lockPath), true)
    : null;

if (! is_array($composer) || json_last_error() !== JSON_ERROR_NONE) {
    $errors[] = 'composer.json is not valid JSON.';
}

if (! is_array($lock) || json_last_error() !== JSON_ERROR_NONE) {
    $errors[] = 'composer.lock is not valid JSON.';
}

if (is_array($composer) && is_array($lock)) {
    $phpConstraint = $composer['require']['php'] ?? null;
    $laravelConstraint = $composer['require']['laravel/framework'] ?? null;

    if (! is_string($phpConstraint) || ! preg_match('/(?:\^|>=?)\s*8\.3(?:\D|$)/', $phpConstraint)) {
        $errors[] = 'composer.json must require PHP 8.3 or newer.';
    }

    if (! is_string($laravelConstraint) || ! preg_match('/\^\s*13(?:\.\d+)?(?:\D|$)/', $laravelConstraint)) {
        $errors[] = 'composer.json must require Laravel 13.x.';
    }

    $lockedLaravel = null;

    foreach (array_merge($lock['packages'] ?? [], $lock['packages-dev'] ?? []) as $package) {
        if (($package['name'] ?? null) === 'laravel/framework') {
            $lockedLaravel = $package['version'] ?? null;
            break;
        }
    }

    if (! is_string($lockedLaravel) || ! preg_match('/^v?13\./', $lockedLaravel)) {
        $errors[] = 'composer.lock must contain laravel/framework 13.x.';
    }

    if (! isset($lock['content-hash']) || ! is_string($lock['content-hash']) || $lock['content-hash'] === '') {
        $errors[] = 'composer.lock must contain a Composer content-hash; run composer validate to verify it against composer.json.';
    }
}

if (is_file($autoloadPath)) {
    require_once $autoloadPath;

    if (class_exists(InstalledVersions::class)
        && InstalledVersions::isInstalled('laravel/framework')) {
        $installedLaravel = InstalledVersions::getPrettyVersion('laravel/framework');

        if (! is_string($installedLaravel) || ! preg_match('/^v?13\./', $installedLaravel)) {
            $errors[] = 'Installed Laravel runtime must be 13.x; found '.($installedLaravel ?? 'unknown').'.';
        }
    }
}

if ($errors !== []) {
    fwrite(STDERR, "Platform version verification failed:\n - ".implode("\n - ", $errors)."\n");
    exit(1);
}

echo 'Platform version verification passed: PHP '.PHP_VERSION.', Laravel 13.x lock requirement.'.PHP_EOL;
