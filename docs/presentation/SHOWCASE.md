<p align="center"><img src="images/banner-en.png" alt="HiTechCloud Software Licenses for Laravel"></p>

# HiTechCloud Software Licenses for Laravel: showcase

**English** · [Tiếng Việt](SHOWCASE.vi.md) · [Back to README](../../README.md)

Licence status, details and keys inside a Laravel hosting panel.

Download: [PowerPoint](hitechcloud-software-licenses-laravel-en.pptx) · [PDF](hitechcloud-software-licenses-laravel-en.pdf)

## Less wiring, same client

| Before | With this project |
| --- | --- |
| Support opens another portal to read a licence key | Your panel shows status and key from the API |
| The PHP client is built by hand in every place that needs it | One singleton, available by injection, facade or container |
| Nobody knows if the settings on the new server are right | hitechcloud:software-licenses:ping checks configuration and connection |

## What the package adds to Laravel

<img src="images/features-en.png" alt="Status; Details; Client from the container; One config file; Typed exceptions; Artisan commands">

## From Composer to the first call

<img src="images/flow-en.png" alt="Install → Configure → Call → Handle errors">

## Packages and files involved

| Part | What it does |
| --- | --- |
| hitechcloud/software-licenses-laravel | This package: provider, facade, config file and commands |
| hitechcloud/software-licenses-sdk | PHP client with 13 endpoints, installed as a dependency |
| hitechcloud/laravel-core | Shared base for all HiTechCloud Laravel packages |
| config/hitechcloud-software-licenses.php | Published configuration, every value can come from .env |
| tests/PackageTest.php | Package tests, run in CI on PHP 8.2 to 8.4 with Laravel 10 to 12 |

## Install and check

1. Require the package with Composer and publish the config file
2. Add the credentials to .env
3. Run the ping command
4. Inject the client where you need it

```bash
composer require hitechcloud/software-licenses-laravel:^0.1
php artisan vendor:publish \
  --tag=hitechcloud-software-licenses-config

# .env
HITECHCLOUD_TOKEN=...
HITECHCLOUD_API_URL=ote      # sandbox, remove for production

php artisan hitechcloud:software-licenses:ping
php artisan hitechcloud:software-licenses:endpoints
```

## Keep in mind

- **Not your own licences.** To license software that you write, use the HiTechCloud Licensing SDK
- **Treat keys as secrets.** Do not write licence keys to logs or build output
- **Use Laravel 12.** Laravel 10 and 11 are end of life: Composer blocks them for security advisories unless you allow it

## Deck preview

[<img src="images/deck-en.png" alt="Deck preview">](hitechcloud-software-licenses-laravel-en.pdf)
