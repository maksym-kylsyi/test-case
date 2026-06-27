# Multi-Tenant Document Validation

PHP 8.3 library that validates `Document` objects against per-tenant rule sets. Built as the iTrans Software Engineer interview test.

For the design rationale see [`DESIGN.md`](DESIGN.md).

## Quick start

```bash
composer install
composer test        # phpunit
composer analyze     # phpstan at level 9
composer check       # analyze + test
composer demo        # runs examples/integration.php
```

Requires PHP 8.3+. No runtime dependencies.

## Layout

```
src/
  Document.php                          # immutable DTO
  ValidationError.php                   # rule name + message, Stringable
  ValidationResult.php                  # immutable, isValid() derived from errors
  ValidationRule.php                    # interface: validate(Document): ValidationError[]
  DocumentValidator.php                 # iterates provider rules, aggregates errors
  Provider/
    RuleProvider.php                    # interface: rulesFor(tenantId): ValidationRule[]
    InMemoryRuleProvider.php            # array-backed (storage)
    CompositeRuleProvider.php           # merges other providers (decorator/composition)
  Rule/
    MaxDocumentSizeRule.php
    MinDocumentSizeRule.php             # extra rule shown for extensibility
    RequiredMetadataRule.php
    ProhibitedWordsRule.php
examples/
  integration.php
tests/
  ... (mirrors src/)
DESIGN.md
composer.json
phpunit.xml
```

## Usage

```php
use App\Validation\Document;
use App\Validation\DocumentValidator;
use App\Validation\Provider\InMemoryRuleProvider;
use App\Validation\Rule\MaxDocumentSizeRule;
use App\Validation\Rule\RequiredMetadataRule;

$provider = new InMemoryRuleProvider([
    'tenant-acme' => [
        new MaxDocumentSizeRule(1024),
        new RequiredMetadataRule(['author', 'type']),
    ],
]);

$validator = new DocumentValidator($provider);

$result = $validator->validate(new Document(
    id: 'doc-1',
    tenantId: 'tenant-acme',
    content: 'Hello world',
    metadata: ['author' => 'maksym', 'type' => 'report'],
));

if (!$result->isValid()) {
    foreach ($result->messages() as $message) {
        echo "- {$message}\n";
    }
}
```

## Writing a new rule

Implement `ValidationRule`, validate parameters at construction, return one `ValidationError` per failure, return an empty list on success:

```php
final class NoUrlsRule implements ValidationRule
{
    public function validate(Document $document): array
    {
        if (preg_match('~https?://~i', $document->content) === 1) {
            return [new ValidationError(self::class, 'Content must not contain URLs.')];
        }
        return [];
    }
}
```

Register it on the provider for whichever tenants need it. The validator does not need to know about it.
