<?php

declare(strict_types=1);

namespace App\Validation\Tests\Rule;

use App\Validation\Document;
use App\Validation\Rule\ProhibitedWordsRule;
use PHPUnit\Framework\TestCase;

final class ProhibitedWordsRuleTest extends TestCase
{
    public function test_passes_when_content_contains_no_prohibited_words(): void
    {
        $rule = new ProhibitedWordsRule(['secret', 'confidential']);
        $doc = new Document(id: 'd', tenantId: 't', content: 'A wholesome report.');

        self::assertSame([], $rule->validate($doc));
    }

    public function test_matches_case_insensitively(): void
    {
        $rule = new ProhibitedWordsRule(['Secret']);
        $doc = new Document(id: 'd', tenantId: 't', content: 'This contains a SECRET passage.');

        self::assertCount(1, $rule->validate($doc));
    }

    public function test_emits_one_error_per_matched_word(): void
    {
        $rule = new ProhibitedWordsRule(['secret', 'confidential']);
        $doc = new Document(
            id: 'd', tenantId: 't',
            content: 'This is a secret confidential memo.',
        );

        self::assertCount(2, $rule->validate($doc));
    }

    public function test_handles_unicode_content(): void
    {
        $rule = new ProhibitedWordsRule(['тайна']);
        $doc = new Document(id: 'd', tenantId: 't', content: 'Это большая ТАЙНА.');

        self::assertCount(1, $rule->validate($doc));
    }

    public function test_rejects_empty_word_list(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        new ProhibitedWordsRule([]);
    }

    public function test_rejects_empty_word_string(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        new ProhibitedWordsRule(['valid', '']);
    }
}
