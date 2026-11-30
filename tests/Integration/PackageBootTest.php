<?php

namespace MM\Meros\Portal\Tests\Integration;

use MM\Meros\Portal\MerosPortal;
use MM\Meros\Testing\FeatureChecks;
use MM\Meros\Testing\PackageTestCase;

/**
 * Checks Portal registration without dispatching routes or rendering authenticated pages.
 */
final class PackageBootTest extends PackageTestCase
{
    /**
     * Select the actual Portal package.
     *
     * @return string
     */
    protected function packageClass(): string
    {
        return MerosPortal::class;
    }

    /**
     * Select its registered provider handle.
     *
     * @return string
     */
    protected function packageHandle(): string
    {
        return 'meros_portal';
    }

    /**
     * Validate every shipped route, Livewire component and portal template.
     *
     * @return void
     */
    public function test_package_resources_register_and_compile(): void
    {
        foreach (['routes', 'livewire', 'views'] as $category) {
            $features = FeatureChecks::select(FeatureChecks::discover($category, $this->packageHandle()));
            foreach ($features as $feature) {
                FeatureChecks::assertFeature($category, $feature);
            }
        }
    }
}
