<?php

declare(strict_types=1);

namespace Tests;

use PHPUnit\Framework\TestCase;

class ThirtyDaysTest extends TestCase
{
    public function testThirtyDaysOutputMatchesApprovedSnapshot(): void
    {
        $argv = ['', '30'];

        ob_start();
        include __DIR__ . '/../fixtures/texttest_fixture.php';
        $output = (string) ob_get_clean();

        self::assertStringEqualsFile(__DIR__ . '/approved/thirty_days.approved.txt', $output);
    }
}
