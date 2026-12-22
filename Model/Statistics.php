<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\MegaMenuCookieConsent\Model;

use Hryvinskyi\CookieConsent\Api\ConsentActivityInterface;
use Hryvinskyi\CookieConsent\Api\Exception\PolicyUnavailableException;
use Hryvinskyi\CookieConsent\Api\VisitorConsentInterface;
use Hryvinskyi\MegaMenuFrontend\Api\ClickConsentInterface;

class Statistics implements ClickConsentInterface
{
    private const CATEGORY = 'statistics';

    /**
     * @param ConsentActivityInterface $activity
     * @param VisitorConsentInterface $visitor
     */
    public function __construct(
        private readonly ConsentActivityInterface $activity,
        private readonly VisitorConsentInterface $visitor
    ) {
    }

    /**
     * @inheritDoc
     */
    public function browser(int $storeId): ?array
    {
        return $this->activity->isServed($storeId)
            ? ['api' => 'hryvinskyiCookieConsent', 'category' => self::CATEGORY]
            : null;
    }

    /**
     * @inheritDoc
     */
    public function allows(): bool
    {
        try {
            return $this->visitor->current()->allows(self::CATEGORY);
        } catch (PolicyUnavailableException) {
            return false;
        }
    }
}
