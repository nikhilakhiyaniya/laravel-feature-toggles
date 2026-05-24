# Laravel Feature Toggles

[![License: MIT](https://img.shields.io/badge/License-MIT-blue.svg)](LICENSE)
[![PHP Version](https://img.shields.io/badge/PHP-8.2%2B-777BB4.svg)](https://www.php.net/)
[![Laravel](https://img.shields.io/badge/Laravel-10.x%20%7C%2011.x%20%7C%2012.x-FF2D20.svg)](https://laravel.com/)

Deterministic feature flags, role/user targeting, and gradual percentage rollouts for Laravel SaaS applications.

## Key Architectural Highlights

- **Deterministic Rollouts:** Consistent CRC32 user-bucketing ensures users never flip-flop between variants.
- **Multi-Criteria Targeting:** Target by user ID, role, or deployment environment.
- **Route Middleware:** Gate entire API routes behind `RequireFeatureFlag` without controller clutter.
- **Fast In-Memory & Pluggable:** Zero external dependencies with clean repository abstraction.

## Architecture & Lifecycle Workflow

```mermaid
flowchart LR
    A["Feature Check"] --> B{"Flag Enabled?"}
    B -- No --> C["false"]
    B -- Yes --> D{"Environment
Matches?"}
    D -- No --> C
    D -- Yes --> E{"User/Role
Allowlisted?"}
    E -- Yes --> F["true"]
    E -- No --> G{"CRC32 Bucket
< Percentage?"}
    G -- Yes --> F
    G -- No --> C
```

## Installation & Setup

```bash
composer require nikhilakhiyaniya/laravel-feature-toggles
```

Publish the package configuration:

```bash
php artisan vendor:publish --tag="feature-toggles-config"
```

## Quick Start

```php
use NikhilAkhiyaniya\FeatureToggles\{EvaluationContext, FeatureManager};

$enabled = app(FeatureManager::class)->isEnabled(
    'new_checkout',
    new EvaluationContext(userId: $user->id, roles: ['beta'])
);
```

## Testing

```bash
composer test
```

## Security & Contributing

If you discover a security vulnerability, please email `nikhilakhiyaniya@gmail.com` instead of using the public issue tracker. Pull requests with unit tests are welcome.

## License

The MIT License (MIT). Please see [LICENSE](LICENSE) for more information.
