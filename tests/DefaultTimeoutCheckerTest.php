<?php

/**
 * Box packing (3D bin packing, knapsack problem).
 *
 * @author Doug Wright
 */
declare(strict_types=1);

namespace DVDoug\BoxPacker;

use DVDoug\BoxPacker\Exception\TimeoutException;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;

#[CoversClass(DefaultTimeoutChecker::class)]
#[CoversClass(TimeoutException::class)]
class DefaultTimeoutCheckerTest extends TestCase
{
    public function testDoesNotThrowBeforeTimeout(): void
    {
        $checker = new DefaultTimeoutChecker(1.0);
        $checker->start(100.0);

        $checker->throwOnTimeout(100.5);

        $this->expectNotToPerformAssertions();
    }

    public function testThrowsWhenTimeoutReached(): void
    {
        $checker = new DefaultTimeoutChecker(1.0);
        $checker->start(100.0);

        try {
            $checker->throwOnTimeout(101.0);
            self::fail('Expected TimeoutException');
        } catch (TimeoutException $e) {
            self::assertSame(1.0, $e->getTimeout());
            self::assertSame(1.0, $e->getSpentTime());
            self::assertSame('Exceeded the timeout', $e->getMessage());
        }
    }
}
