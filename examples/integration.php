<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use App\Validation\Document;
use App\Validation\DocumentValidator;
use App\Validation\Provider\CompositeRuleProvider;
use App\Validation\Provider\InMemoryRuleProvider;
use App\Validation\Rule\MaxDocumentSizeRule;
use App\Validation\Rule\MinDocumentSizeRule;
use App\Validation\Rule\ProhibitedWordsRule;
use App\Validation\Rule\RequiredMetadataRule;
use App\Validation\ValidationResult;

const TENANT_A       = 'tenant-a';
const TENANT_B       = 'tenant-b';
const TENANT_UNKNOWN = 'unknown';

// Rules every tenant inherits (e.g. platform-wide policy).
$globalProvider = new InMemoryRuleProvider([
    TENANT_A => [new ProhibitedWordsRule(['malware', 'phishing'])],
    TENANT_B => [new ProhibitedWordsRule(['malware', 'phishing'])],
]);

// Per-tenant rules configured by the tenant itself.
$tenantProvider = new InMemoryRuleProvider([
    TENANT_A => [
        new MaxDocumentSizeRule(1024),
        new RequiredMetadataRule(['author', 'type']),
        new ProhibitedWordsRule(['confidential', 'secret']),
    ],
    TENANT_B => [
        new MinDocumentSizeRule(5),
        new MaxDocumentSizeRule(64),
        new RequiredMetadataRule(['author']),
    ],
]);

// Composite merges global + tenant rules transparently for the validator.
$validator = new DocumentValidator(
    new CompositeRuleProvider($globalProvider, $tenantProvider),
);

$documents = [
    new Document(
        id: 'doc-1',
        tenantId: TENANT_A,
        content: 'Quarterly performance summary for the leadership team.',
        metadata: ['author' => 'maksym', 'type' => 'report'],
    ),
    new Document(
        id: 'doc-2',
        tenantId: TENANT_A,
        content: str_repeat('This document is confidential. ', 50),
        metadata: ['author' => 'maksym'],
    ),
    new Document(
        id: 'doc-3',
        tenantId: TENANT_B,
        content: 'Tiny note',
        metadata: ['author' => 'maksym'],
    ),
    new Document(
        id: 'doc-4',
        tenantId: TENANT_A,
        content: 'Heads up: we found malware in the inbox today.',
        metadata: ['author' => 'maksym', 'type' => 'incident'],
    ),
    new Document(
        id: 'doc-5',
        tenantId: TENANT_UNKNOWN,
        content: 'No rules configured for this tenant.',
    ),
];

foreach ($documents as $doc) {
    render($doc, $validator->validate($doc));
}

function render(Document $doc, ValidationResult $result): void
{
    $status = $result->isValid() ? 'VALID' : 'INVALID';

    echo "Document {$doc->id} (tenant: {$doc->tenantId}): {$status}", PHP_EOL;

    foreach ($result->messages() as $message) {
        echo "  - {$message}", PHP_EOL;
    }
    echo PHP_EOL;
}
