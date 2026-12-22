<?php declare(strict_types=1);
/*
 * (c) shopware AG <info@shopware.com>
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Shopware\PayPalSDK\Tests\Integration\Struct;

use Monolog\Handler\TestHandler;
use Monolog\Level;
use Monolog\Logger;
use Monolog\LogRecord;
use OpenApi\Annotations\OpenApi;
use OpenApi\Annotations\Schema;
use OpenApi\Attributes\Property;
use OpenApi\Generator;
use PHPUnit\Framework\Attributes\CoversNothing;
use PHPUnit\Framework\TestCase;
use Shopware\PayPalSDK\Struct\Struct;
use Shopware\PayPalSDK\Struct\V1\Token;
use Shopware\PayPalSDK\Tools\OpenApi\StructConformance;
use Shopware\PayPalSDK\Util\CaseConverter;

/**
 * @internal
 */
#[CoversNothing]
class OpenAPISchemaTest extends TestCase
{
    public const DIRS = [
        __DIR__ . '/../../../src/Struct/AgenticCommerce/V1',
        __DIR__ . '/../../../src/Struct/V1',
        __DIR__ . '/../../../src/Struct/V2',
        __DIR__ . '/../../../src/Struct/V3',
    ];

    public const CONVERSION_EXCEPTIONS = [
        'Shopware' => null,
        'Struct' => null,
        'PayPalSDK' => 'paypal',
        'OAuth' => 'oauth',
        'ThreeDSecure' => '3d_secure',
    ];

    public const IGNORED_LOG_MESSAGES = [
        'Required @OA\PathItem() not found',
        'Required @OA\Info() not found',
    ];

    /**
     * SDK internal properties that are intentionally not part of the generated schema,
     * as they are never sent or received - keyed by class, holding the property names.
     */
    public const INTERNAL_PROPERTIES = [
        Token::class => ['cached'],
    ];

    private OpenApi $oa;

    private TestHandler $logHandler;

    protected function setUp(): void
    {
        $this->logHandler = new TestHandler();
        $logger = new Logger('test', [$this->logHandler]);

        foreach (self::DIRS as $dir) {
            static::assertDirectoryExists($dir);
        }

        $oa = (new Generator($logger))->generate(self::DIRS);

        static::assertInstanceOf(OpenApi::class, $oa, 'OpenAPI schema could not be generated.');

        $this->oa = $oa;
    }

    public function testAllPropertiesHaveSchemas(): void
    {
        $failures = [];

        foreach ($this->oa->_analysis->classes as $class => $classContext) {
            $schema = $this->schemaForSource($class);

            if (!$schema?->schema || $schema->schema === Generator::UNDEFINED) {
                continue;
            }

            if (!\class_exists($class)) {
                static::fail('Class ' . $class . ' does not exist.');
            }

            $refClass = new \ReflectionClass($class);
            foreach ($refClass->getProperties() as $property) {
                // the analysis keys classes with a leading backslash, ::class does not
                if (\in_array($property->getName(), self::INTERNAL_PROPERTIES[\ltrim($class, '\\')] ?? [], true)) {
                    continue;
                }

                if (\count($property->getAttributes(Property::class)) === 0) {
                    $failures[] = $class . '::' . $property->getName() . ' is missing an OA\Property annotation.';
                }
            }
        }

        static::assertSame([], $failures, \implode(\PHP_EOL, $failures));
    }

    public function testGenerationWithoutWarningsOrErrors(): void
    {
        $failures = [];

        /** @var LogRecord $record */
        foreach ($this->logHandler->getRecords() as $record) {
            if ($record->level->isLowerThan(Level::Notice) || $this->ignorableRecord($record)) {
                continue;
            }

            $failures[] = $record->level->getName() . ': ' . $record->message;
        }

        static::assertSame([], $failures, \implode(\PHP_EOL, $failures));
    }

    public function testClassSchemaNaming(): void
    {
        $failures = [];

        foreach ($this->oa->_analysis->classes as $class => $classContext) {
            $schema = $this->schemaForSource($class);

            if (!$schema?->schema || $schema->schema === Generator::UNDEFINED) {
                continue;
            }

            $expectedSchema = $this->namespaceToSchema($class);

            if ($expectedSchema !== $schema->schema) {
                $failures[] = $class . ' was expected to have a schema name of "' . $expectedSchema . '" but has "' . $schema->schema . '" instead.';
            }
        }

        static::assertSame([], $failures, \implode(\PHP_EOL, $failures));
    }

    /**
     * `jsonSerialize()` leaves null out, so a field is absent rather than null, and `required` lists the fields that are always there.
     */
    public function testRequiredListsNonNullableProperties(): void
    {
        $failures = [];

        foreach ($this->oa->_analysis->classes as $class => $classContext) {
            $schema = $this->schemaForSource($class);

            if (!$schema || !\class_exists($class)) {
                continue;
            }

            // swagger-php moves the properties of a schema that extends another schema into an allOf member
            $properties = \is_array($schema->properties) ? $schema->properties : [];
            foreach (\is_array($schema->allOf) ? $schema->allOf : [] as $member) {
                $properties = [...$properties, ...(\is_array($member->properties) ? $member->properties : [])];
            }

            $expected = [];
            foreach ($properties as $property) {
                if ($property->nullable === true) {
                    $failures[] = $class . '::$' . $property->property . ' is nullable in the schema';
                }

                $name = $property->_context->property;
                if (\is_string($name) && \property_exists($class, $name) && !(new \ReflectionProperty($class, $name))->getType()?->allowsNull()) {
                    $expected[] = $property->property;
                }
            }

            $required = \is_array($schema->required) ? $schema->required : [];
            \sort($expected);
            \sort($required);

            if ($required !== $expected) {
                $failures[] = \sprintf('%s requires [%s] instead of its non-nullable properties [%s]', $class, \implode(', ', $required), \implode(', ', $expected));
            }
        }

        static::assertSame([], $failures, \implode(\PHP_EOL, $failures));
    }

    /**
     * Generated types match the JSON only if every property names the field `jsonSerialize()` writes.
     */
    public function testPropertiesNameTheirJsonField(): void
    {
        $failures = [];

        foreach ($this->oa->_analysis->classes as $class => $classContext) {
            $class = \ltrim($class, '\\');
            if (!\is_subclass_of($class, Struct::class)) {
                continue;
            }

            $reflection = new \ReflectionClass($class);
            foreach ($reflection->getProperties() as $property) {
                $attribute = $property->getAttributes(Property::class)[0] ?? null;
                if ($attribute === null || $property->getDeclaringClass()->getName() !== $class) {
                    continue;
                }

                $expected = StructConformance::serializedField($reflection, $property) ?? CaseConverter::normalize($property->getName());
                $name = $attribute->getArguments()['property'] ?? null;
                if ($name !== $expected) {
                    $failures[] = \sprintf('%s::$%s is named "%s" instead of "%s"', $class, $property->getName(), \is_string($name) ? $name : 'nothing', $expected);
                }
            }
        }

        static::assertSame([], $failures, \implode(\PHP_EOL, $failures));
    }

    public function testEmptyStructSchemasAreObjects(): void
    {
        $failures = [];

        foreach ($this->oa->_analysis->classes as $class => $classContext) {
            $schema = $this->schemaForSource($class);

            if (!$schema?->schema || $schema->schema === Generator::UNDEFINED || !\class_exists($class)) {
                continue;
            }

            $refClass = new \ReflectionClass($class);

            if (
                $refClass->isAbstract()
                || !$refClass->isSubclassOf(Struct::class)
                || \count($refClass->getProperties()) > 0
            ) {
                continue;
            }

            if ($schema->type !== 'object') {
                $failures[] = $class . ' is an empty struct but its schema type is not "object".';
            }
        }

        static::assertSame([], $failures, \implode(\PHP_EOL, $failures));
    }

    public function testNullablePropertiesCanBeReadAndAssignedNull(): void
    {
        $failures = [];

        foreach ($this->oa->_analysis->classes as $class => $classContext) {
            if (!\class_exists($class) || !\is_subclass_of($class, Struct::class)) {
                continue;
            }

            $reflection = new \ReflectionClass($class);
            if ($reflection->isAbstract()) {
                continue;
            }

            foreach ($reflection->getProperties() as $property) {
                if (!$property->getType()?->allowsNull()) {
                    continue;
                }

                $setter = 'set' . \ucfirst($property->getName());
                if (!$reflection->hasMethod($setter)) {
                    continue;
                }

                try {
                    $instance = $reflection->newInstance();
                    $reflection->getMethod($setter)->invoke($instance, null);
                    static::assertNull($property->getValue($instance));
                } catch (\Throwable $e) {
                    $failures[] = $class . '::' . $setter . ' rejects null: ' . $e->getMessage();
                }

                $getter = 'get' . \ucfirst($property->getName());
                if (!$reflection->hasMethod($getter)) {
                    $getter = \preg_match('/^is[A-Z]/', $property->getName())
                        ? $property->getName()
                        : 'is' . \ucfirst($property->getName());
                }

                try {
                    $reflection->getMethod($getter)->invoke($reflection->newInstance());
                } catch (\Throwable $e) {
                    $failures[] = $class . '::' . $getter . ' cannot be called on a fresh instance: ' . $e->getMessage();
                }
            }
        }

        static::assertSame([], $failures, \implode(\PHP_EOL, $failures));
    }

    private function schemaForSource(string $class): ?Schema
    {
        if (\method_exists($this->oa->_analysis, 'getAnnotationForSource')) {
            $schema = $this->oa->_analysis->getAnnotationForSource($class, Schema::class);

            return $schema instanceof Schema ? $schema : null;
        }

        if (!\method_exists($this->oa->_analysis, 'getSchemaForSource')) {
            return null;
        }

        $schema = (new \ReflectionMethod($this->oa->_analysis, 'getSchemaForSource'))->invoke($this->oa->_analysis, $class);

        return $schema instanceof Schema ? $schema : null;
    }

    private function namespaceToSchema(string $fqdn): string
    {
        $parts = \explode('\\', $fqdn); // split fqdn into parts
        $parts = \array_map(fn ($part) => $this->camelToSnakeCase($part), $parts); // normalize each part to snake_case
        $parts = \array_filter($parts, static fn ($part) => (bool) $part); // remove empty parts

        return \implode('_', $parts);
    }

    private function camelToSnakeCase(string $input): string
    {
        $input = \str_replace(
            \array_keys(self::CONVERSION_EXCEPTIONS),
            \array_map(
                static fn (?string $v) => (string) $v,
                \array_values(self::CONVERSION_EXCEPTIONS),
            ),
            $input
        );

        return CaseConverter::normalize($input, false);
    }

    private function ignorableRecord(LogRecord $record): bool
    {
        foreach (self::IGNORED_LOG_MESSAGES as $message) {
            if (\str_contains($record->message, $message)) {
                return true;
            }
        }

        return false;
    }
}
