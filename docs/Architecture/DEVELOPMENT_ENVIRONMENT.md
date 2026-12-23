# Development Environment

## Windows and Laragon

This project is developed on Windows with Laragon. The verified CLI runtime used for this phase is PHP 8.3.26 at `D:\laragon\bin\php\php-8.3.26-nts-Win32-vs16-x64\php.exe`. PHP and Composer are not available by their short names on the current process PATH, so use the full executable paths or configure a terminal session through Laragon. Do not change the machine PATH as part of this guide.

The verified application version is Laravel Framework 13.49.0. Composer 2.4.1 is available as `D:\laragon\bin\composer\composer.phar` and can be run with the Laragon PHP executable:

```powershell
$php = 'D:\laragon\bin\php\php-8.3.26-nts-Win32-vs16-x64\php.exe'
$composer = 'D:\laragon\bin\composer\composer.phar'
& $php $composer --version
& $php artisan --version
```

Use the version guard to verify runtime and locked platform requirements:

```powershell
& $php scripts/ci/verify-platform.php
```

## Setup and environment file

From the project root, install the already declared dependency versions from the lock file:

```powershell
& $php $composer install --no-interaction --prefer-dist
Copy-Item .env.example .env
& $php artisan key:generate
```

Keep `.env` local. Never commit it or put access keys into source or documentation. The project default is MySQL at `127.0.0.1:3306`, database `pazar`, username `root`, with an empty local password. These settings are in `.env.example`; keep real credentials only in the ignored `.env`. Do not apply migrations or reset the database as part of connection checks.

## Artisan and database

Use the Laravel CLI through the Laragon PHP binary:

```powershell
& $php artisan list
& $php artisan about
```

The current `.env` uses the verified MySQL connection settings above. Laravel's connection was checked with a read-only `SELECT 1`. Review the target and take a backup before applying migrations. This guide does not authorize resetting, refreshing, or otherwise changing an existing database.

## Tests and quality checks

```powershell
& $php $composer validate --no-check-publish
& $php scripts/ci/verify-platform.php
& $php artisan test
& $php vendor/bin/pint --test
```

The current test configuration uses an in-memory SQLite database. The test suite should not use the developer database. Pint is present in the locked dependencies. CI uses the same platform validation and test checks.

## Cache

For local troubleshooting, Laravel exposes targeted cache commands:

```powershell
& $php artisan optimize:clear
```

This clears generated application caches for the current environment. Avoid clearing caches while a production service is using the same storage.

## Git

The repository was initialized locally for Phase 01 because no verified remote was present. No remote is configured. Run `git status --short`, inspect the staged changes with `git diff --cached`, and confirm secrets, databases, `vendor/`, generated files, and backups are excluded before committing. A commit requires the repository owner's real Git name and email; do not invent them. Do not push until a verified remote and explicit authorization exist.

## CI

The GitHub Actions workflow is `.github/workflows/quality.yml`. It pins PHP to 8.3, installs from `composer.lock`, validates Composer metadata and the platform guard, runs tests, and checks formatting with Pint. A local `act` runner or hosted GitHub Actions result has not been assumed; workflow success requires an actual run.
