<?php

declare(strict_types=1);

namespace Webconsulting\Skillflow\Tests\Unit\Templates;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

/**
 * WCAG 2.5.3 (label in name): a copy button shows "Copy" and is named
 * "Copy the install command for …". The name has to contain the shown word as
 * a word: Hungarian showed "Másolás" and was named "… másolása" (axe
 * label-content-name-mismatch, found by a crawl of the lab's sites on 2026-12-05).
 */
final class CopyLabelInNameTest extends TestCase
{
    /**
     * @return iterable<string, array{string, string}>
     */
    public static function names(): iterable
    {
        foreach (['', 'de.', 'zh.', 'hu.'] as $prefix) {
            foreach (['pack.copy', 'detail.install.copy', 'detail.prompt.copy'] as $id) {
                yield ($prefix ?: 'en.') . $id => [$prefix, $id];
            }
        }
    }

    #[DataProvider('names')]
    public function testTheNameContainsTheShownWord(string $prefix, string $id): void
    {
        $xml = (string)file_get_contents(dirname(__DIR__, 3) . '/Resources/Private/Language/' . $prefix . 'search.xlf');
        $shown = self::label($xml, 'copy.button', $prefix === '');
        $name = self::label($xml, $id, $prefix === '');
        self::assertNotNull($shown);
        self::assertNotNull($name);
        // CJK has no spaces between words: a substring is enough there.
        $words = preg_split('/[^\p{L}\p{N}]+/u', mb_strtolower($name)) ?: [];
        self::assertTrue(
            in_array(mb_strtolower($shown), $words, true) || preg_match('/\p{Han}/u', $shown) === 1 && str_contains($name, $shown),
            sprintf('"%s" does not contain "%s"', $name, $shown),
        );
    }

    private static function label(string $xml, string $id, bool $source): ?string
    {
        $element = $source ? 'source' : 'target';
        if (preg_match('#<trans-unit id="' . preg_quote($id, '#') . '"[^>]*>.*?<' . $element . '[^>]*>(.*?)</' . $element . '>#s', $xml, $match) !== 1) {
            return null;
        }

        return html_entity_decode($match[1], ENT_QUOTES | ENT_XML1, 'UTF-8');
    }
}
