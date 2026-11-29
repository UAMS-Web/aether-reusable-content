<?php

/**
 * Pest configuration for the add-on.
 *
 * Integration tests boot a minimal Statamic through Orchestra Testbench via
 * `Tests\TestCase`; Unit tests stay on PHPUnit's own base class and boot
 * nothing. Shared helpers and custom expectations go here when the suite
 * grows them.
 */

declare(strict_types=1);

use Mockery\MockInterface;
use Statamic\Query\Builder;
use UAMSWeb\Aether\ReusableContent\Tests\TestCase;

pest()->extend(TestCase::class)->in('Integration');

/**
 * A mock of Statamic's query builder, typed as the builder a scope's `apply()` takes.
 *
 * @return Builder&MockInterface The mock.
 */
function mockQueryBuilder(): Builder&MockInterface
{
    $builder = Mockery::mock(Builder::class);

    return $builder instanceof Builder ? $builder : throw new LogicException('Mockery did not build a query builder.');
}
