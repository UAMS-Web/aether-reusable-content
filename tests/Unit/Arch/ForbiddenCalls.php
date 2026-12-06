<?php

declare(strict_types=1);

namespace UAMSWeb\Aether\ReusableContent\Tests\Unit\Arch;

/**
 * A class that makes two of the calls `tests/Unit/ArchTest.php` forbids in `src/`.
 *
 * It exists only so the architecture rules' controls have a known violation to find: a rule that
 * matches nothing passes, and these calls prove the matcher sees each kind of name.
 */
final class ForbiddenCalls
{
    /**
     * Build a query string, a network helper call the `src/` rule forbids.
     *
     * @param  array<string, string>  $query  The query parameters.
     * @return string The query string.
     */
    public function query(array $query): string
    {
        // Call a network helper
        return http_build_query($query);
    }

    /**
     * Write to the output, a call the `src/` rule forbids.
     */
    public function debug(string $value): void
    {
        // Call a debugging function
        var_dump($value);
    }
}
