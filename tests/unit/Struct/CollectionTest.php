<?php declare(strict_types=1);
/*
 * (c) shopware AG <info@shopware.com>
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Shopware\PayPalSDK\Tests\Unit\Struct;

use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\UsesClass;
use PHPUnit\Framework\TestCase;
use Shopware\PayPalSDK\Struct\Collection;
use Shopware\PayPalSDK\Struct\V2\Common\Address;
use Shopware\PayPalSDK\Struct\V2\Common\Money;
use Shopware\PayPalSDK\Tests\Fixture\Struct\TestStruct\Foo;
use Shopware\PayPalSDK\Tests\Fixture\Struct\TestStruct\FooCollection;

/**
 * @internal
 */
#[CoversClass(Collection::class)]
#[UsesClass(TestCollection::class)]
#[UsesClass(Foo::class)]
#[UsesClass(FooCollection::class)]
class CollectionTest extends TestCase
{
    public function testConstructor(): void
    {
        $elements = [(new Money())->assign(['value' => '1']), (new Money())->assign(['value' => '2'])];
        $collection = new TestCollection($elements);

        static::assertEquals($elements, $collection->getElements());
    }

    public function testConstructorKeepingKeys(): void
    {
        $elements = ['z' => (new Money())->assign(['value' => '1']), 'y' => (new Money())->assign(['value' => '2'])];
        $collection = new TestCollection($elements);

        static::assertEquals($elements, $collection->getElements());
    }

    public function testClear(): void
    {
        $collection = new TestCollection();
        $collection->add((new Money())->assign(['value' => '1']));
        $collection->add((new Money())->assign(['value' => '2']));

        $collection->clear();
        static::assertSame([], $collection->getElements());
    }

    public function testCount(): void
    {
        $collection = new TestCollection();
        static::assertEquals(0, $collection->count());

        $collection->add((new Money())->assign(['value' => '1']));
        $collection->add((new Money())->assign(['value' => '2']));
        static::assertEquals(2, $collection->count());
    }

    public function testGetNumericKeys(): void
    {
        $collection = new TestCollection();
        static::assertEquals([], $collection->getKeys());

        $collection->add((new Money())->assign(['value' => '1']));
        $collection->add((new Money())->assign(['value' => '2']));
        static::assertEquals([0, 1], $collection->getKeys());
    }

    public function testHasWithNumericKey(): void
    {
        $collection = new TestCollection();
        static::assertFalse($collection->has(0));

        $collection->add((new Money())->assign(['value' => '1']));
        $collection->add((new Money())->assign(['value' => '2']));
        static::assertTrue($collection->has(0));
        static::assertTrue($collection->has(1));
    }

    public function testMap(): void
    {
        $collection = new TestCollection();
        $collection->map(static function (): void {
            static::fail('map should not be called for empty collection');
        });

        $collection->add((new Money())->assign(['value' => '1']));
        $collection->add((new Money())->assign(['value' => '2']));
        $result = $collection->map(static fn (Money $element) => $element->getValue() . '_test');
        static::assertEquals(['1_test', '2_test'], $result);
    }

    public function testFmap(): void
    {
        $collection = new TestCollection();
        $collection->fmap(static function (): void {
            static::fail('fmap should not be called for empty collection');
        });

        $collection->add((new Money())->assign(['value' => '1']));
        $collection->add((new Money())->assign(['value' => '2']));
        $filtered = $collection->fmap(static fn (Money $element) => $element->getValue() === '1' ? false : $element->getValue() . '_test');
        static::assertEquals([1 => '2_test'], $filtered);
    }

    public function testSort(): void
    {
        $collection = new TestCollection();

        $collection->sort(static function (): void {
            static::fail('fmap should not be called for empty collection');
        });

        $collection->add((new Money())->assign(['value' => '3']));
        $collection->add((new Money())->assign(['value' => '1']));
        $collection->add((new Money())->assign(['value' => '2']));

        $collection->sort(static fn (Money $a, Money $b) => \strcmp($a->getValue(), $b->getValue()));

        static::assertEquals([1, 2, 0], $collection->getKeys());
    }

    public function testFilter(): void
    {
        $collection = new TestCollection();
        $collection->filter(static function (): void {
            static::fail('filter should not be called for empty collection');
        });

        $collection->add((new Money())->assign(['value' => '1']));
        $collection->add((new Money())->assign(['value' => '2']));
        $collection->add((new Money())->assign(['value' => '3']));

        $filtered = $collection->filter(static fn (Money $element) => $element->getValue() !== '2');
        static::assertEquals([0, 2], $filtered->getKeys());
    }

    public function testFind(): void
    {
        $first = (new Money())->assign(['value' => '1']);
        $second = (new Money())->assign(['value' => '2']);
        $third = (new Money())->assign(['value' => '2']);
        $collection = new TestCollection([$first, $second, $third]);

        static::assertSame($second, $collection->find(static fn (Money $element) => $element->getValue() === '2'));
        static::assertNull($collection->find(static fn (Money $element) => $element->getValue() === '3'));
    }

    public function testAny(): void
    {
        $collection = new TestCollection();
        static::assertFalse($collection->any(static fn () => true));

        $collection->add((new Money())->assign(['value' => '1']));
        $collection->add((new Money())->assign(['value' => '2']));

        static::assertTrue($collection->any(static fn (Money $element) => $element->getValue() === '2'));
        static::assertFalse($collection->any(static fn (Money $element) => $element->getValue() === '3'));
    }

    public function testSlice(): void
    {
        $collection = new TestCollection();
        static::assertSame([], $collection->slice(0)->getElements());

        $collection->add((new Money())->assign(['value' => '1']));
        $collection->add((new Money())->assign(['value' => '2']));
        $collection->add((new Money())->assign(['value' => '3']));

        static::assertEquals([1, 2], \array_keys($collection->slice(1)->getElements()));
        static::assertEquals([1], \array_keys($collection->slice(1, 1)->getElements()));
    }

    public function testGetElements(): void
    {
        $elements = [
            (new Money())->assign(['value' => '1']),
            (new Money())->assign(['value' => '2']),
        ];
        $collection = new TestCollection();
        static::assertEquals([], $collection->getElements());

        $collection->add($elements[0]);
        $collection->add($elements[1]);

        static::assertEquals($elements, $collection->getElements());
    }

    public function testJsonSerialize(): void
    {
        $elements = [
            (new Money())->assign(['value' => '1']),
            (new Money())->assign(['value' => '2']),
        ];
        $collection = new TestCollection();
        static::assertEquals(
            [],
            $collection->jsonSerialize()
        );

        $collection->add($elements[0]);
        $collection->add($elements[1]);

        static::assertEquals(
            [$elements[0]->jsonSerialize(), $elements[1]->jsonSerialize()],
            $collection->jsonSerialize()
        );
    }

    public function testJsonSerializeRecursesIntoNestedStructs(): void
    {
        $first = Foo::from([
            'foo_baz' => 'firstFoo',
            'bar' => ['bar' => 'firstBar'],
        ]);
        $second = Foo::from([
            'foo_baz' => 'secondFoo',
            'bar' => ['bar' => 'secondBar'],
        ]);

        $collection = new FooCollection([$first, $second]);

        static::assertSame(
            [
                [
                    'foo_baz' => 'firstFoo',
                    'bar' => ['bar' => 'firstBar'],
                ],
                [
                    'foo_baz' => 'secondFoo',
                    'bar' => ['bar' => 'secondBar'],
                ],
            ],
            $collection->jsonSerialize()
        );
    }

    public function testJsonSerializeRoundTripsThroughJsonEncode(): void
    {
        $collection = FooCollection::from([
            ['foo_baz' => 'firstFoo', 'bar' => ['bar' => 'firstBar']],
            ['foo_baz' => 'secondFoo', 'bar' => ['bar' => 'secondBar']],
        ]);

        $encoded = \json_encode($collection);
        static::assertNotFalse($encoded);

        static::assertSame($collection->jsonSerialize(), \json_decode($encoded, true));
    }

    public function testJsonSerializeWritesEmptyElementsAsObjects(): void
    {
        static::assertSame('[{}]', \json_encode(new FooCollection([new Foo()])));
    }

    public function testJsonSerializeReindexesNonSequentialKeys(): void
    {
        $collection = new FooCollection();
        $collection->set('a', Foo::from(['foo_baz' => 'firstFoo']));
        $collection->set('b', Foo::from(['foo_baz' => 'secondFoo']));

        static::assertSame(
            [
                ['foo_baz' => 'firstFoo'],
                ['foo_baz' => 'secondFoo'],
            ],
            $collection->jsonSerialize()
        );
    }

    public function testFirst(): void
    {
        $collection = new TestCollection();
        static::assertNull($collection->first());

        $firstElement = (new Money())->assign(['value' => '1']);
        $collection->add($firstElement);
        $collection->add((new Money())->assign(['value' => '2']));

        static::assertEquals($firstElement, $collection->first());
    }

    public function testLast(): void
    {
        $collection = new TestCollection();
        static::assertNull($collection->last());

        $collection->add((new Money())->assign(['value' => '1']));
        $lastElement = (new Money())->assign(['value' => '2']);
        $collection->add($lastElement);

        static::assertEquals($lastElement, $collection->last());
    }

    public function testGetAt(): void
    {
        $collection = new TestCollection();
        static::assertFalse($collection->has(0));

        $firstElement = (new Money())->assign(['value' => '1']);
        $collection->add($firstElement);
        $lastElement = (new Money())->assign(['value' => '2']);
        $collection->add($lastElement);
        static::assertEquals($firstElement, $collection->getAt(0));
        static::assertEquals($lastElement, $collection->getAt(1));
    }

    public function testAddInvalidType(): void
    {
        $collection = new TestCollection();
        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage('Expected collection element of type ' . Money::class . ' got ' . Address::class);
        // @phpstan-ignore-next-line
        $collection->add(new Address());
    }

    public function testArrayAccessAppendsAndReplacesElements(): void
    {
        $collection = new TestCollection();
        $first = (new Money())->assign(['value' => '1']);
        $second = (new Money())->assign(['value' => '2']);

        $collection[] = $first;
        $collection[] = $second;

        static::assertSame([$first, $second], $collection->getElements());

        $collection[0] = $second;
        static::assertSame([$second, $second], $collection->getElements());
    }

    public function testArrayAccessAppendValidatesElementType(): void
    {
        $collection = new TestCollection();

        $this->expectException(\InvalidArgumentException::class);
        // @phpstan-ignore-next-line offsetAssign.valueType
        $collection[] = new Address();
    }
}

/**
 * @internal
 *
 * @extends Collection<Money>
 */
class TestCollection extends Collection
{
    public static function getExpectedClass(): string
    {
        return Money::class;
    }
}
