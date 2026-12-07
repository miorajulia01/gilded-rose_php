<?php

declare(strict_types=1);

namespace GildedRose\Updater;

use GildedRose\Item;

/**
 * Aged Brie gains one quality per day, and two once its sell-by date has passed.
 */
final class AgedBrieUpdater extends BaseItemUpdater
{
    protected function updateQualityForTheDay(Item $item): void
    {
        self::increaseQuality($item);
    }

    protected function updateQualityOnceExpired(Item $item): void
    {
        self::increaseQuality($item);
    }
}
