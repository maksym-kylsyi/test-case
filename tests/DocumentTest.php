<?php

declare(strict_types=1);

namespace App\Validation\Tests;

use App\Validation\Document;
use PHPUnit\Framework\TestCase;

final class DocumentTest extends TestCase
{
    public function test_exposes_constructor_arguments_as_readonly_properties(): void
    {
        $doc = new Document(
            id: 'doc-1',
            tenantId: 'tenant-a',
            content: 'hello',
            metadata: ['k' => 'v'],
        );

        self::assertSame('doc-1', $doc->id);
        self::assertSame('tenant-a', $doc->tenantId);
        self::assertSame('hello', $doc->content);
        self::assertSame(['k' => 'v'], $doc->metadata);
    }

    public function test_metadata_defaults_to_empty_array(): void
    {
        $doc = new Document(id: 'd', tenantId: 't', content: 'c');

        self::assertSame([], $doc->metadata);
    }
}
