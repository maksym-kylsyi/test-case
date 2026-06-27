<?php

declare(strict_types=1);

namespace App\Validation\Tests;

use App\Validation\Document;
use App\Validation\DocumentValidator;
use App\Validation\Provider\InMemoryRuleProvider;
use App\Validation\Rule\MaxDocumentSizeRule;
use App\Validation\Rule\ProhibitedWordsRule;
use App\Validation\Rule\RequiredMetadataRule;
use PHPUnit\Framework\TestCase;

final class DocumentValidatorTest extends TestCase
{
    public function test_unknown_tenant_yields_valid_result(): void
    {
        $validator = new DocumentValidator(new InMemoryRuleProvider([]));
        $doc = new Document(id: 'd', tenantId: 'nope', content: 'anything');

        $result = $validator->validate($doc);

        self::assertTrue($result->isValid());
        self::assertSame([], $result->errors());
    }

    public function test_tenant_with_no_rules_yields_valid_result(): void
    {
        $validator = new DocumentValidator(new InMemoryRuleProvider(['t' => []]));
        $doc = new Document(id: 'd', tenantId: 't', content: 'anything');

        self::assertTrue($validator->validate($doc)->isValid());
    }

    public function test_all_rules_passing_yields_valid_result(): void
    {
        $validator = new DocumentValidator(new InMemoryRuleProvider([
            't' => [
                new MaxDocumentSizeRule(100),
                new RequiredMetadataRule(['author']),
            ],
        ]));
        $doc = new Document(id: 'd', tenantId: 't', content: 'short', metadata: ['author' => 'm']);

        self::assertTrue($validator->validate($doc)->isValid());
    }

    public function test_aggregates_all_errors_across_multiple_failing_rules(): void
    {
        $validator = new DocumentValidator(new InMemoryRuleProvider([
            't' => [
                new MaxDocumentSizeRule(1),
                new RequiredMetadataRule(['author', 'type']),
                new ProhibitedWordsRule(['secret']),
            ],
        ]));
        $doc = new Document(id: 'd', tenantId: 't', content: 'this is a secret memo');

        $result = $validator->validate($doc);

        self::assertFalse($result->isValid());
        self::assertCount(4, $result->errors());
    }

    public function test_preserves_rule_order_in_errors(): void
    {
        $validator = new DocumentValidator(new InMemoryRuleProvider([
            't' => [
                new ProhibitedWordsRule(['secret']),
                new MaxDocumentSizeRule(1),
            ],
        ]));
        $doc = new Document(id: 'd', tenantId: 't', content: 'secret');
        $messages = $validator->validate($doc)->messages();

        self::assertStringContainsString('prohibited word', $messages[0]);
        self::assertStringContainsString('exceeds maximum', $messages[1]);
    }

    public function test_does_not_deduplicate_errors_emitted_by_different_rules(): void
    {
        $validator = new DocumentValidator(new InMemoryRuleProvider([
            't' => [
                new ProhibitedWordsRule(['secret']),
                new ProhibitedWordsRule(['secret']),
            ],
        ]));
        $doc = new Document(id: 'd', tenantId: 't', content: 'secret');

        self::assertCount(2, $validator->validate($doc)->errors());
    }
}
