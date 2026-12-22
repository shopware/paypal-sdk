<?php declare(strict_types=1);
/*
 * (c) shopware AG <info@shopware.com>
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Shopware\PayPalSDK\Util;

/**
 * Converter to convert between snake_case and camelCase.
 */
final class CaseConverter
{
    /**
     * Keys PayPal names other than the snake_case of the property.
     */
    private const array IRREGULAR_KEYS = [
        'encType' => 'encType',
        'line1' => 'line1',
        'line2' => 'line2',
        'p24' => 'p24',
    ];

    /**
     * Convert from camelCase to snake_case.
     */
    public static function normalize(string $propertyName, bool $withNumbers = true): string
    {
        /** @phpstan-ignore-next-line argument.type */
        return self::IRREGULAR_KEYS[$propertyName] ?? strtolower(preg_replace('/[A-Z' . ($withNumbers ? '0-9' : '') . ']/', '_\\0', lcfirst($propertyName)));
    }

    /**
     * Convert from snake_case to camelCase.
     */
    public static function denormalize(string $propertyName): string
    {
        /** @phpstan-ignore-next-line argument.type */
        return lcfirst(preg_replace_callback('/(^|_|\.)+(.)/', static fn ($match) => ($match[1] === '.' ? '_' : '') . strtoupper($match[2]), $propertyName));
    }
}
