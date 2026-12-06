<?php

declare(strict_types=1);

namespace Webconsulting\Skillflow\Tests\Unit\Templates;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

/**
 * A skill's name, description and SKILL.md body are English source texts the
 * catalogue does not translate. On a German, Chinese or Hungarian page they
 * must say so (WCAG 3.1.2, language of parts): every element that prints them
 * carries lang="en".
 */
final class SkillTextLanguageTest extends TestCase
{
    /**
     * @return iterable<string, array{string, string}>
     */
    public static function untranslatedSkillTexts(): iterable
    {
        $row = 'Resources/Private/Solr/Partials/Skills/Row.html';
        $detail = 'Resources/Private/Templates/SkillDetail/Show.html';
        yield 'finder: name' => [$row, '<h3 class="sf-row__title" lang="en">'];
        yield 'finder: description' => [$row, '<p class="sf-row__description" lang="en">'];
        yield 'finder: matched SKILL.md text' => [$row, '<span lang="en"><f:format.raw>{snippet}</f:format.raw></span>'];
        yield 'detail: name' => [$detail, 'id="sf-skill-title-{skill.uid}" lang="en">{skill.name}</h1>'];
        yield 'detail: description' => [$detail, '<p class="sf-skill__lead" lang="en">{skill.description}</p>'];
        yield 'detail: SKILL.md body' => [$detail, '<div class="sf-doc" id="sf-doc-{skill.uid}" lang="en"'];
        yield 'detail: related name' => [$detail, 'href="{other.url}" lang="en">{other.name}</a>'];
        yield 'detail: related description' => [$detail, '<p class="sf-related__text" lang="en">'];
    }

    #[Test]
    #[DataProvider('untranslatedSkillTexts')]
    public function untranslatedSkillTextIsMarkedAsEnglish(string $template, string $expected): void
    {
        $source = (string)file_get_contents(dirname(__DIR__, 3) . '/' . $template);
        self::assertStringContainsString($expected, $source);
    }
}
