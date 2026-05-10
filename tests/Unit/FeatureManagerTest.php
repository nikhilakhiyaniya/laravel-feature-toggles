<?php

declare(strict_types=1);

namespace NikhilAkhiyaniya\FeatureToggles\Tests\Unit;

use NikhilAkhiyaniya\FeatureToggles\EvaluationContext;
use NikhilAkhiyaniya\FeatureToggles\FeatureManager;
use NikhilAkhiyaniya\FeatureToggles\FlagRule;
use NikhilAkhiyaniya\FeatureToggles\Repositories\ArrayFlagRepository;
use PHPUnit\Framework\TestCase;

class FeatureManagerTest extends TestCase
{
    public function test_evaluates_roles_users_and_environments(): void
    {
        $repo = new ArrayFlagRepository([
            'new_billing' => new FlagRule(
                enabled: true,
                percentage: 0,
                allowUsers: [99],
                allowRoles: ['beta'],
                environments: ['staging', 'production'],
            ),
        ]);

        $manager = new FeatureManager($repo);

        $this->assertTrue($manager->isEnabled('new_billing', new EvaluationContext(userId: 99)));
        $this->assertTrue($manager->isEnabled('new_billing', new EvaluationContext(userId: 5, roles: ['beta'])));
        $this->assertFalse($manager->isEnabled('new_billing', new EvaluationContext(userId: 5, roles: ['member'])));
        $this->assertFalse($manager->isEnabled('new_billing', new EvaluationContext(userId: 99, environment: 'local')));
    }

    public function test_deterministic_percentage_rollout_is_consistent_per_user(): void
    {
        $repo = new ArrayFlagRepository([
            'search_v2' => new FlagRule(enabled: true, percentage: 50),
        ]);
        $manager = new FeatureManager($repo);

        $ctx = new EvaluationContext(userId: 42);
        $first = $manager->isEnabled('search_v2', $ctx);
        $second = $manager->isEnabled('search_v2', $ctx);

        $this->assertSame($first, $second);
    }
}
