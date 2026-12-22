<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\MegaMenuCookieConsent\Test\Unit;

use Hryvinskyi\CookieConsent\Api\ConsentActivityInterface;
use Hryvinskyi\CookieConsent\Api\Data\ConsentInterface;
use Hryvinskyi\CookieConsent\Api\Exception\PolicyUnavailableException;
use Hryvinskyi\CookieConsent\Api\Exception\PolicyUnavailableReason;
use Hryvinskyi\CookieConsent\Api\VisitorConsentInterface;
use Hryvinskyi\MegaMenuCookieConsent\Model\Statistics;
use PHPUnit\Framework\TestCase;

class StatisticsTest extends TestCase
{
    public function testBothSidesUseStatisticsAndOnlyTheReceiptReadsTheVisitor(): void
    {
        $activity = $this->createStub(ConsentActivityInterface::class);
        $activity->method('isServed')->willReturnMap([[2, true], [3, false]]);
        $consent = $this->createStub(ConsentInterface::class);
        $consent->method('allows')->willReturnMap([['statistics', true]]);
        $visitor = $this->createMock(VisitorConsentInterface::class);
        $visitor->expects(self::once())->method('current')->willReturn($consent);
        $policy = new Statistics($activity, $visitor);
        self::assertNull($policy->browser(3));
        self::assertSame(['api' => 'hryvinskyiCookieConsent', 'category' => 'statistics'], $policy->browser(2));
        self::assertTrue($policy->allows());
    }

    public function testAnUnavailablePolicyDeniesCollection(): void
    {
        $visitor = $this->createStub(VisitorConsentInterface::class);
        $visitor->method('current')->willThrowException(
            new PolicyUnavailableException(PolicyUnavailableReason::InvalidPolicy, 2)
        );
        $policy = new Statistics($this->createStub(ConsentActivityInterface::class), $visitor);
        self::assertFalse($policy->allows());
    }
}
