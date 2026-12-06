<?php

declare(strict_types=1);

use UAMSWeb\Aether\ReusableContent\Tests\Unit\Arch\ForbiddenCalls;

/**
 * Architecture rules for `src/`. Each rule is paired with a control that asserts the rule's matcher
 * sees a known violation, because a rule that matches nothing (a namespace misspelled, a class moved)
 * passes and reads as proof.
 *
 * No rule forbids `App` classes: `arch()` resolves installed symbols only, and an add-on has no
 * `App` class installed, so such a rule passes whatever `src/` references and cannot be given a
 * control that fails.
 *
 * `arch()` reads direct references only: a class name built in a string, or reached by dynamic
 * dispatch, is not seen, and a green result is not a behavior guarantee.
 *
 * @command  vendor/bin/pest tests/Unit/ArchTest.php
 */
const SRC_NAMESPACE = 'UAMSWeb\Aether\ReusableContent';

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
