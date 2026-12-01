<?php declare(strict_types=1);
/*
 * (c) shopware AG <info@shopware.com>
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Shopware\PayPalSDK\Tests\Unit\Exception;

use GuzzleHttp\Psr7\Response;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Shopware\PayPalSDK\Exception\ApiException;
use Shopware\PayPalSDK\Exception\OAuthApiException;
use Shopware\PayPalSDK\Struct\Error\DetailCollection;
use Shopware\PayPalSDK\Struct\V1\Common\LinkCollection;

/**
 * @internal
 */
#[CoversClass(ApiException::class)]
#[CoversClass(OAuthApiException::class)]
class ApiExceptionTest extends TestCase
{
    public function test(): void
    {
        $response = new Response(200, body: '{"key":"value"}');

        $exception = new ApiException(
            ApiException::CODE_INVALID_CLIENT,
            'Some reason',
            $response,
        );

        static::assertSame(ApiException::CODE_INVALID_CLIENT, $exception->getErrorCode());
        static::assertSame('Some reason', $exception->getReason());
        static::assertSame(200, $exception->getStatusCode());
        static::assertSame('{"key":"value"}', $exception->getBody());
        static::assertTrue($exception->is(ApiException::CODE_INVALID_CLIENT));
        static::assertEquals([
            'status' => '200',
            'code' => 'invalid_client',
            'title' => 'Some reason',
            'detail' => 'The error "invalid_client" occurred with the following message: Some reason.',
            'meta' => ['details' => [], 'links' => []],
        ], $exception->jsonSerialize());
        static::assertSame(
            'The error "invalid_client" occurred with the following message: Some reason.',
            $exception->getMessage()
        );
    }

    public function testDebugId(): void
    {
        $exception = new OAuthApiException(ApiException::CODE_INVALID_CLIENT, 'Client Authentication failed', new Response(401), 'f2ea4b1c6e1c');

        static::assertSame('f2ea4b1c6e1c', $exception->debugId);
        static::assertSame('f2ea4b1c6e1c', $exception->getDebugId());
    }

    public function testDebugIdIsOptional(): void
    {
        $exception = new ApiException(ApiException::CODE_SERVICE_UNAVAILABLE, 'PayPal is unavailable.', new Response(503));

        static::assertNull($exception->getDebugId());
    }

    public function testDotTrim(): void
    {
        $response = new Response(200, body: '{"key":"value"}');

        $exception = new ApiException(
            ApiException::CODE_INVALID_CLIENT,
            'Some reason.',
            $response,
        );

        static::assertSame('The error "invalid_client" occurred with the following message: Some reason.', $exception->getMessage());
    }

    public function testDetailsAndLinks(): void
    {
        $details = DetailCollection::from([[
            'description' => 'Invalid format',
            'field' => 'some-field',
            'value' => 'some-value',
        ]]);
        $links = LinkCollection::from([[
            'rel' => 'some-rel',
            'href' => 'some-href',
        ]]);

        $exception = new ApiException(ApiException::CODE_INVALID_REQUEST, 'Some reason', new Response(400), links: $links, details: $details);

        static::assertSame($details, $exception->getDetails());
        static::assertSame($links, $exception->getLinks());
        static::assertSame('The error "INVALID_REQUEST" occurred with the following message: Some reason. | (some-field) Invalid format', $exception->getMessage());
        static::assertSame([
            'details' => [['field' => 'some-field', 'value' => 'some-value', 'description' => 'Invalid format']],
            'links' => [['href' => 'some-href', 'rel' => 'some-rel']],
        ], $exception->jsonSerialize()['meta']);
    }

    #[DataProvider('provideIs')]
    public function testIs(bool $is, string ...$codes): void
    {
        $details = DetailCollection::from([['issue' => ApiException::CODE_DUPLICATE_INVOICE_ID]]);
        $exception = new ApiException(ApiException::CODE_INVALID_REQUEST, 'Some message', new Response(400), details: $details);

        static::assertSame($is, $exception->is(...$codes));
    }

    public static function provideIs(): \Generator
    {
        yield 'error code' => [true, ApiException::CODE_INVALID_REQUEST];
        yield 'issue' => [true, ApiException::CODE_DUPLICATE_INVOICE_ID];
        yield 'one of error code or issue' => [true, ApiException::CODE_INVALID_CLIENT, ApiException::CODE_DUPLICATE_INVOICE_ID];
        yield 'neither' => [false, ApiException::CODE_INVALID_CLIENT, ApiException::CODE_INVALID_RESOURCE_ID];
    }
}
