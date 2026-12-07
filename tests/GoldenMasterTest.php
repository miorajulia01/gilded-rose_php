<?php

declare(strict_types=1);

namespace Tests;

use GildedRose\GildedRose;
use GildedRose\Item;
use PHPUnit\Framework\TestCase;

/**
 * Golden master: compares the evolution of a very large number of items over several days
 * with a reference output generated from the original code.
 *
 * To regenerate the reference (only when a behavior change is intended):
 * GOLDEN_UPDATE=1 vendor/bin/phpunit tests/GoldenMasterTest.php
 */
class GoldenMasterTest extends TestCase
{
    private const NAMES = [
        '+5 Dexterity Vest',
        'Aged Brie',
        'Sulfuras, Hand of Ragnaros',
        'Backstage passes to a TAFKAL80ETC concert',
    ];

    private const DAYS = 3;

    private const REFERENCE = __DIR__ . '/resources/golden-master.txt';

    public function testBehaviorMatchesTheGoldenMaster(): void
    {
        $actual = $this->simulate();

        if (getenv('GOLDEN_UPDATE') === '1') {
            $this->writeReference($actual);
        }

        $expected = file_get_contents(self::REFERENCE);
        $this->assertIsString($expected, 'The golden master reference file is missing.');

        $this->assertSame(str_replace("\r\n", "\n", $expected), $actual);
    }

    private function simulate(): string
    {
        $output = '';

        foreach (self::NAMES as $name) {
            for ($sellIn = -2; $sellIn <= 15; $sellIn++) {
                for ($quality = 0; $quality <= 50; $quality++) {
                    $output .= $this->simulateOne($name, $sellIn, $quality);
                }
            }
        }

        // Sulfuras is legendary: its quality is 80.
        for ($sellIn = -2; $sellIn <= 15; $sellIn++) {
            $output .= $this->simulateOne('Sulfuras, Hand of Ragnaros', $sellIn, 80);
        }

        return $output;
    }

    private function simulateOne(string $name, int $sellIn, int $quality): string
    {
        $item = new Item($name, $sellIn, $quality);
        $app = new GildedRose([$item]);

        $line = (string) $item;

        for ($day = 1; $day <= self::DAYS; $day++) {
            $app->updateQuality();
            $line .= ' -> ' . $item->sellIn . ',' . $item->quality;
        }

        return $line . "\n";
    }

    private function writeReference(string $contents): void
    {
        $directory = dirname(self::REFERENCE);

        if (! is_dir($directory)) {
            mkdir($directory, 0777, true);
        }

        file_put_contents(self::REFERENCE, $contents);
    }
}
