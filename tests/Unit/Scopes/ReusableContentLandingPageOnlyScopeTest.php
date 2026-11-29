<?php

declare(strict_types=1);

use Mockery\Adapter\Phpunit\MockeryPHPUnitIntegration;
use UAMSWeb\Aether\ReusableContent\Scopes\ReusableContentLandingPageOnly;

uses(MockeryPHPUnitIntegration::class);

covers(ReusableContentLandingPageOnly::class);

/**
 * @command  vendor/bin/pest tests/Unit/Scopes/ReusableContentLandingPageOnlyScopeTest.php
 */
it('applies filters for the reusable content landing page', function (): void {
    $scope = new ReusableContentLandingPageOnly;
    $query = mockQueryBuilder();
    $query->shouldReceive('where')
        ->once()
        ->with(
            'collection',
            'reusable_content'
        )
        ->andReturnSelf();
    $query->shouldReceive('where')
        ->once()
        ->with(
            'blueprint',
            'reusable_content_landing_page'
        )
        ->andReturnSelf();

    $scope->apply(
        $query,
        []
    );
});
