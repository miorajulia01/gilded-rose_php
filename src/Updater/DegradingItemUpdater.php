<?php

declare(strict_types=1);

namespace GildedRose\Updater;

use GildedRose\Item;

/**
 * Items that lose quality over time.
 *
 * The amount lost per day is injected, so normal items (1) and conjured
 * items (2) share the same rule instead of duplicating it.
 */
final class DegradingItemUpdater extends BaseItemUpdater
{
    public function __construct(
        private int $qualityLossPerDay
    ) {
    }

    protected function updateQualityForTheDay(Item $item): void
    {
        $this->loseQuality($item);
    }

    protected function updateQualityOnceExpired(Item $item): void
    {
        $this->loseQuality($item);
    }

    private function loseQuality(Item $item): void
    {
        for ($lost = 0; $lost < $this->qualityLossPerDay; ++$lost) {
            self::decreaseQuality($item);
        }
    }
}
