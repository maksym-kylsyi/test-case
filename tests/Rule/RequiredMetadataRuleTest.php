<?php

declare(strict_types=1);

namespace App\Validation\Tests\Rule;

use App\Validation\Document;
use App\Validation\Rule\RequiredMetadataRule;
use PHPUnit\Framework\TestCase;

final class RequiredMetadataRuleTest extends TestCase
{
    public function test_passes_when_all_keys_present_with_non_empty_values(): void
    {
        $rule = new RequiredMetadataRule(['author', 'type']);
        $doc = new Document(
            id: 'd', tenantId: 't', content: 'c',
            metadata: ['author' => 'maksym', 'type' => 'invoice'],
        );

        self::assertSame([], $rule->validate($doc));
    }

    public function test_emits_one_error_per_missing_key(): void
    {
        $rule = new RequiredMetadataRule(['author', 'type', 'category']);
        $doc = new Document(id: 'd', tenantId: 't', content: 'c', metadata: ['author' => 'm']);
        $errors = $rule->validate($doc);

        self::assertCount(2, $errors);
        self::assertStringContainsString("'type'", $errors[0]->message);
        self::assertStringContainsString("'category'", $errors[1]->message);
    }

    public function test_treats_null_value_as_missing(): void
    {
        $rule = new RequiredMetadataRule(['author']);
        $doc = new Document(id: 'd', tenantId: 't', content: 'c', metadata: ['author' => null]);

        self::assertCount(1, $rule->validate($doc));
    }

    public function test_treats_empty_string_as_missing(): void
    {
        $rule = new RequiredMetadataRule(['author']);
        $doc = new Document(id: 'd', tenantId: 't', content: 'c', metadata: ['author' => '']);

        self::assertCount(1, $rule->validate($doc));
    }

    public function test_rejects_construction_with_empty_array(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        new RequiredMetadataRule([]);
    }

    public function test_rejects_construction_with_non_string_keys(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        new RequiredMetadataRule(['author', 42]);
    }
}
