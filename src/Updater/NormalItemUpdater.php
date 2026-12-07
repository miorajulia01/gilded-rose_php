<?php

declare(strict_types=1);

namespace GildedRose\Updater;

use GildedRose\Item;

/**
 * Normal items lose one quality per day, and two once their sell-by date has passed.
 */
final class NormalItemUpdater extends BaseItemUpdater
{
    protected function updateQualityForTheDay(Item $item): void
    {
        self::decreaseQuality($item);
    }

    protected function updateQualityOnceExpired(Item $item): void
    {
        self::decreaseQuality($item);
    }
}
