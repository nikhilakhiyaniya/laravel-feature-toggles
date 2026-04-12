<?php

declare(strict_types=1);

namespace NikhilAkhiyaniya\FeatureToggles;

final class FlagRule
{
    /**
     * @param list<string|int> $allowUsers
     * @param list<string> $allowRoles
     * @param list<string> $environments
     */
    public function __construct(
        public readonly bool $enabled = false,
        public readonly int $percentage = 100,
        public readonly array $allowUsers = [],
        public readonly array $allowRoles = [],
        public readonly array $environments = [],
    ) {
    }

    /** @param array<string, mixed> $config */
    public static function fromArray(array $config): self
    {
        return new self(
            enabled: (bool) ($config['enabled'] ?? false),
            percentage: max(0, min(100, (int) ($config['percentage'] ?? 100))),
            allowUsers: array_values((array) ($config['users'] ?? [])),
            allowRoles: array_values((array) ($config['roles'] ?? [])),
            environments: array_values((array) ($config['environments'] ?? [])),
        );
    }
}
