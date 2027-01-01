<?php

/**
 * Box packing (3D bin packing, knapsack problem).
 *
 * @author Doug Wright
 */
declare(strict_types=1);

namespace DVDoug\BoxPacker\Test;

use DVDoug\BoxPacker\Exception\TimeoutException;
use DVDoug\BoxPacker\TimeoutChecker;

/**
 * Deterministic TimeoutChecker for tests: throws on the Nth throwOnTimeout() call.
 */
class ThrowOnNthCallTimeoutChecker implements TimeoutChecker
{
    private int $calls = 0;

    public function __construct(
        private readonly float $timeout,
        private readonly int $throwOnCall = 1,
    ) {
    }

    public function start(?float $startTime = null): void
    {
    }

    public function throwOnTimeout(?float $currentTime = null, string $message = 'Exceeded the timeout'): void
    {
        ++$this->calls;
        if ($this->calls >= $this->throwOnCall) {
            throw new TimeoutException($message, (float) $this->calls, $this->timeout);
        }
    }

    public function getCallCount(): int
    {
        return $this->calls;
    }
}
