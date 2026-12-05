<?php

declare(strict_types=1);

use Rector\CodeQuality\Rector\Expression\InlineIfToExplicitIfRector;
use Rector\Config\RectorConfig;
use Rector\PHPUnit\Set\PHPUnitSetList;
use Ssch\TYPO3Rector\Set\Typo3LevelSetList;

return RectorConfig::configure()
    ->withPaths([
        __DIR__ . '/../Build',
        __DIR__ . '/../Classes',
        __DIR__ . '/../Configuration',
        __DIR__ . '/../Tests',
    ])
    ->withSkip([
        // keep the TYPO3 standard guard "defined('TYPO3') || die();"
        InlineIfToExplicitIfRector::class => [
            __DIR__ . '/../Configuration/TCA',
        ],
    ])
    ->withPhpSets(php82: true)
    ->withPreparedSets(deadCode: true, codeQuality: true)
    ->withSets([
        Typo3LevelSetList::UP_TO_TYPO3_14,
        PHPUnitSetList::COMPOSER_BASED,
    ]);