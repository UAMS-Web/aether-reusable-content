<?php

declare(strict_types=1);

use Mockery\Adapter\Phpunit\MockeryPHPUnitIntegration;
use UAMSWeb\Aether\ReusableContent\Scopes\ReusableContentBasicPageOnly;

uses(MockeryPHPUnitIntegration::class);

covers(ReusableContentBasicPageOnly::class);

/**
 * @command  vendor/bin/pest tests/Unit/Scopes/ReusableContentBasicPageOnlyScopeTest.php
 */
it('apply filters reusable content basic page', function (): void {
    $scope = new ReusableContentBasicPageOnly;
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
            'reusable_content_basic_page'
        )
        ->andReturnSelf();

    $scope->apply(
        $query,
        []
    );
});
