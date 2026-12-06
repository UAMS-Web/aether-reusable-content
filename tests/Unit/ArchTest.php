<?php

declare(strict_types=1);

use UAMSWeb\Aether\ReusableContent\ServiceProvider;
use UAMSWeb\Aether\ReusableContent\Tests\Unit\Arch\ForbiddenCalls;

/**
 * Architecture rules for `src/`. Each rule is paired with a control that asserts the rule's matcher
 * sees a known violation, because a rule that matches nothing (a namespace misspelled, a class moved)
 * passes and reads as proof.
 *
 * `arch()` reads direct references only: a class name built in a string, or reached by dynamic
 * dispatch, is not seen, and a green result is not a behavior guarantee.
 *
 * @command  vendor/bin/pest tests/Unit/ArchTest.php
 */
const SRC_NAMESPACE = 'UAMSWeb\Aether\ReusableContent';

// An add-on is installed into many sites and must not reach into any one site's own classes
arch('the add-on uses no class from the host site')
    ->expect(SRC_NAMESPACE)
    ->not->toUse('App');

// Control: the matcher sees a namespace-prefix reference where one is made
arch('the host-site rule sees a namespace prefix where one is used')
    ->expect(ServiceProvider::class)
    ->toUse('Statamic');

// Shipped code makes no network call, no unmanaged file write and no debug or shell call
arch('the add-on makes no debugging, shell, network or file-write call')
    ->expect(SRC_NAMESPACE)
    ->not->toUse([
        'dd',
        'dump',
        'var_dump',
        'eval',
        'exec',
        'shell_exec',
        'passthru',
        'system',
        'curl_init',
        'file_put_contents',
        'fopen',
    ]);

// Controls: the matcher sees a function call where one is made, for a debugging function and a network helper
arch('the call rule sees a debugging function where one is called')
    ->expect(ForbiddenCalls::class)
    ->toUse('var_dump');

arch('the call rule sees a network helper where one is called')
    ->expect(ForbiddenCalls::class)
    ->toUse('http_build_query');
