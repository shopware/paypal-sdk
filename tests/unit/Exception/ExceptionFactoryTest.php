<?php declare(strict_types=1);
/*
 * (c) shopware AG <info@shopware.com>
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Shopware\PayPalSDK\Tests\Unit\Exception;

use Http\Discovery\Psr17Factory;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Shopware\PayPalSDK\Exception\ApiException;
use Shopware\PayPalSDK\Exception\ExceptionFactory;
use Shopware\PayPalSDK\Exception\OAuthApiException;
use Shopware\PayPalSDK\Exception\RetryAfterApiException;
use Shopware\PayPalSDK\Struct\Error\Error;

/**
 * @internal
 */
#[CoversClass(ExceptionFactory::class)]
#[CoversClass(RetryAfterApiException::class)]
class ExceptionFactoryTest extends TestCase
{
    private Psr17Factory $factory;

    protected function setUp(): void
    {
        $this->factory = new Psr17Factory();
    }

    public function testCreateFromResponse(): void
    {
        $error = new Error();
        $error->setName(ApiException::CODE_DUPLICATE_INVOICE_ID);
        $error->setMessage('Duplicate invoice ID');
        $error->setDebugId('1234567890');

        $response = $this->factory
            ->createResponse()
            ->withBody($this->factory->createStream(\json_encode($error, \JSON_THROW_ON_ERROR)))
            ->withStatus(400);

        $exception = ExceptionFactory::createFromResponse($response);

        static::assertSame(ApiException::class, $exception::class);
        static::assertSame('The error "DUPLICATE_INVOICE_ID" occurred with the following message: Duplicate invoice ID.', $exception->getMessage());
        static::assertSame('1234567890', $exception->debugId, 'Without the header, the debug ID comes from the body.');
    }

    /**
     * Bodies PayPal sent in the sandbox.
     */
    #[DataProvider('provideAuthenticationFailureIsOAuthApiException')]
    public function testAuthenticationFailureIsOAuthApiException(string $body, string $code, string $reason): void
    {
        $response = $this->factory->createResponse(401)
            ->withHeader('PayPal-Debug-Id', 'f1234567890ab')
            ->withBody($this->factory->createStream($body));

        $exception = ExceptionFactory::createFromResponse($response);

        static::assertInstanceOf(OAuthApiException::class, $exception);
        static::assertSame($code, $exception->getErrorCode());
        static::assertSame($reason, $exception->getReason());
        static::assertSame('f1234567890ab', $exception->debugId);
    }

    public static function provideAuthenticationFailureIsOAuthApiException(): \Generator
    {
        yield 'wrong client secret' => ['{"error":"invalid_client","error_description":"Client Authentication failed"}', ApiException::CODE_INVALID_CLIENT, 'Client Authentication failed'];
        yield 'revoked or expired access token' => ['{"error":"invalid_token","error_description":"Access Token not found in cache"}', ApiException::CODE_INVALID_TOKEN, 'Access Token not found in cache'];
        yield 'malformed access token' => ['{"error":"invalid_token","error_description":"Token signature verification failed"}', ApiException::CODE_INVALID_TOKEN, 'Token signature verification failed'];
        yield 'unknown auth assertion subject' => ['{"error":"invalid_subject","error_description":"Subject Authentication failed"}', ApiException::CODE_INVALID_SUBJECT, 'Subject Authentication failed'];
        yield 'unknown authorization code' => ['{"error":"invalid_authz_code","error_description":"Authorization code not found in cache"}', ApiException::CODE_INVALID_AUTHZ_CODE, 'Authorization code not found in cache'];
        yield 'invalid refresh token' => ['{"error":"invalid_refresh_token","error_description":"Refresh token is invalid"}', ApiException::CODE_INVALID_REFRESH_TOKEN, 'Refresh token is invalid'];
        yield 'mismatching redirect URI' => ['{"error":"invalid_redirect_uri","error_description":"Redirect uri does not match"}', ApiException::CODE_INVALID_REDIRECT_URI, 'Redirect uri does not match'];
        yield 'OAuth error without description' => ['{"error":"invalid_token"}', ApiException::CODE_INVALID_TOKEN, 'Unauthorized'];
        yield 'missing authorization header' => [
            '{"name":"AUTHENTICATION_FAILURE","message":"Authentication failed due to invalid authentication credentials or a missing Authorization header.","links":[{"href":"https://developer.paypal.com/docs/api/overview/#error","rel":"information_link"}]}',
            ApiException::CODE_AUTHENTICATION_FAILURE,
            'Authentication failed due to invalid authentication credentials or a missing Authorization header.',
        ];
    }

    public function testRestErrorTakesTheDebugIdFromTheHeader(): void
    {
        $response = $this->factory->createResponse(404)
            ->withHeader('PayPal-Debug-Id', 'f202559f6bf99')
            ->withBody($this->factory->createStream('{"name":"RESOURCE_NOT_FOUND","message":"The specified resource does not exist.","debug_id":"f202559f6bf99","details":[{"issue":"INVALID_RESOURCE_ID"}]}'));

        $exception = ExceptionFactory::createFromResponse($response);

        static::assertSame('f202559f6bf99', $exception->debugId);
        static::assertTrue($exception->is(ApiException::CODE_INVALID_RESOURCE_ID));
    }

    public function testRestAuthenticationFailureKeepsLinksAndDetails(): void
    {
        $response = $this->factory->createResponse(401)->withBody($this->factory->createStream(\json_encode([
            'name' => ApiException::CODE_AUTHENTICATION_FAILURE,
            'message' => 'Authentication failed due to invalid authentication credentials or a missing Authorization header.',
            'details' => [['issue' => 'MISSING_AUTHORIZATION_HEADER']],
            'links' => [['href' => 'https://developer.paypal.com/docs/api/overview/#error', 'rel' => 'information_link']],
        ], \JSON_THROW_ON_ERROR)));

        $exception = ExceptionFactory::createFromResponse($response);

        static::assertInstanceOf(OAuthApiException::class, $exception);
        static::assertTrue($exception->is('MISSING_AUTHORIZATION_HEADER'));
        static::assertCount(1, $exception->getLinks());
    }

    #[DataProvider('provideOtherErrorIsApiException')]
    public function testOtherErrorIsApiException(int $status, string $body, string $code): void
    {
        $response = $this->factory->createResponse($status)->withBody($this->factory->createStream($body));

        $exception = ExceptionFactory::createFromResponse($response);

        static::assertSame(ApiException::class, $exception::class);
        static::assertSame($code, $exception->getErrorCode());
    }

    public static function provideOtherErrorIsApiException(): \Generator
    {
        yield 'malformed client token domain' => [401, '{"error":"invalid_domain","error_description":"Domain format not valid"}', ApiException::CODE_INVALID_DOMAIN];
        yield 'unsupported grant type' => [400, '{"error":"unsupported_grant_type","error_description":"unsupported grant_type"}', ApiException::CODE_UNSUPPORTED_GRANT_TYPE];
        yield 'unknown response type' => [400, '{"error":"invalid_response_type","error_description":"Invalid response type for the request: [unknown, token]"}', ApiException::CODE_INVALID_RESPONSE_TYPE];
        yield 'missing permission' => [
            403,
            '{"name":"NOT_AUTHORIZED","debug_id":"f95522028ac18","message":"Authorization failed due to insufficient permissions.","details":[{"issue":"NOT_AUTHORIZED","description":"Authorization failed due to insufficient permissions."}]}',
            ApiException::CODE_NOT_AUTHORIZED,
        ];
    }

    #[DataProvider('provideUnstructured401IsOAuthApiException')]
    public function testUnstructured401IsOAuthApiException(string $body, string $reason): void
    {
        $response = $this->factory->createResponse(401)->withBody($this->factory->createStream($body));

        $exception = ExceptionFactory::createFromResponse($response);

        static::assertInstanceOf(OAuthApiException::class, $exception);
        static::assertSame(ApiException::CODE_UNKNOWN, $exception->getErrorCode());
        static::assertSame($reason, $exception->getReason());
    }

    public static function provideUnstructured401IsOAuthApiException(): \Generator
    {
        yield 'empty' => ['', 'Unauthorized'];
        yield 'plain text' => ['Gateway authentication rejected', 'Gateway authentication rejected'];
        yield 'JSON scalar' => ['"Access denied"', '"Access denied"'];
        yield 'missing error code' => ['{"error_description":"Access denied"}', '{"error_description":"Access denied"}'];
        yield 'empty error code' => ['{"error":""}', '{"error":""}'];
        yield 'nested error' => ['{"error":{"message":"Access denied"}}', '{"error":{"message":"Access denied"}}'];
        yield 'numeric error code' => ['{"error":401}', '{"error":401}'];
        yield 'invalid description' => ['{"error":"invalid_client","error_description":[]}', '{"error":"invalid_client","error_description":[]}'];
        yield 'invalid URI' => ['{"error":"invalid_client","error_uri":123}', '{"error":"invalid_client","error_uri":123}'];
    }

    public function testCreateFromResponseWithoutBody(): void
    {
        $response = $this->factory
            ->createResponse()
            ->withStatus(400);

        $exception = ExceptionFactory::createFromResponse($response);

        static::assertSame(ApiException::class, $exception::class);
        static::assertSame('The error "UNKNOWN" occurred with the following message: Bad Request.', $exception->getMessage());
    }

    public function testCreateFromResponseWithBodyMalformed(): void
    {
        $response = $this->factory
            ->createResponse()
            ->withBody($this->factory->createStream('something'))
            ->withStatus(400);

        $exception = ExceptionFactory::createFromResponse($response);

        static::assertSame(ApiException::class, $exception::class);
        static::assertSame('The error "UNKNOWN" occurred with the following message: something.', $exception->getMessage());
    }

    public function testCreateFromResponseWithRetryAfterSeconds(): void
    {
        $error = new Error();
        $error->setName('OTHER_RATE_LIMIT');
        $error->setMessage('Rate limit reached');
        $error->setDebugId('1234567890');

        $response = $this->factory
            ->createResponse()
            ->withHeader('Retry-After', '120')
            ->withBody($this->factory->createStream(\json_encode($error, \JSON_THROW_ON_ERROR)))
            ->withStatus(429);

        $exception = ExceptionFactory::createFromResponse($response);

        static::assertInstanceOf(RetryAfterApiException::class, $exception);
        static::assertSame('OTHER_RATE_LIMIT', $exception->getErrorCode());
        static::assertNotNull($exception->getRetryAt());
        static::assertNotNull($exception->getRetryDelay());
        static::assertGreaterThanOrEqual(110000, $exception->getRetryDelay());
        static::assertLessThanOrEqual(120000, $exception->getRetryDelay());
    }

    public function testCreateFromResponse429WithoutBodyKeepsRetryAfter(): void
    {
        $response = $this->factory
            ->createResponse()
            ->withHeader('Retry-After', '120')
            ->withStatus(429);

        $exception = ExceptionFactory::createFromResponse($response);

        static::assertInstanceOf(RetryAfterApiException::class, $exception);
        static::assertSame(ApiException::CODE_UNKNOWN, $exception->getErrorCode());
        static::assertGreaterThanOrEqual(110000, $exception->getRetryDelay());
    }

    public function testCreateFromResponseWithRateLimitCodeWithoutTooManyRequestsStatus(): void
    {
        $error = new Error();
        $error->setName(ApiException::CODE_RATE_LIMIT_REACHED);
        $error->setMessage('Rate limit reached');
        $error->setDebugId('1234567890');

        $response = $this->factory
            ->createResponse()
            ->withHeader('Retry-After', '120')
            ->withBody($this->factory->createStream(\json_encode($error, \JSON_THROW_ON_ERROR)))
            ->withStatus(400);

        $exception = ExceptionFactory::createFromResponse($response);

        static::assertSame(ApiException::class, $exception::class);
        static::assertSame(ApiException::CODE_RATE_LIMIT_REACHED, $exception->getErrorCode());
    }

    public function testCreateFromResponseWithRetryAfterDate(): void
    {
        $error = new Error();
        $error->setName(ApiException::CODE_RATE_LIMIT_REACHED);
        $error->setMessage('Rate limit reached');
        $error->setDebugId('1234567890');

        $response = $this->factory
            ->createResponse()
            ->withHeader('Retry-After', (new \DateTimeImmutable('+2 minutes', new \DateTimeZone('GMT')))->format('D, d M Y H:i:s \G\M\T'))
            ->withBody($this->factory->createStream(\json_encode($error, \JSON_THROW_ON_ERROR)))
            ->withStatus(429);

        $exception = ExceptionFactory::createFromResponse($response);

        static::assertInstanceOf(RetryAfterApiException::class, $exception);
        static::assertNotNull($exception->getRetryAt());
        static::assertNotNull($exception->getRetryDelay());
        static::assertGreaterThanOrEqual(110000, $exception->getRetryDelay());
        static::assertLessThanOrEqual(120000, $exception->getRetryDelay());
    }

    public function testCreateFromResponseWithInvalidRetryAfter(): void
    {
        $error = new Error();
        $error->setName(ApiException::CODE_RATE_LIMIT_REACHED);
        $error->setMessage('Rate limit reached');
        $error->setDebugId('1234567890');

        $response = $this->factory
            ->createResponse()
            ->withHeader('Retry-After', 'not-a-date')
            ->withBody($this->factory->createStream(\json_encode($error, \JSON_THROW_ON_ERROR)))
            ->withStatus(429);

        $exception = ExceptionFactory::createFromResponse($response);

        static::assertInstanceOf(RetryAfterApiException::class, $exception);
        static::assertNull($exception->getRetryAt());
        static::assertNull($exception->getRetryDelay());
    }

    public function testCreateFromResponseWihBodyEmpty(): void
    {
        $response = $this->factory
            ->createResponse()
            ->withBody($this->factory->createStream(''))
            ->withStatus(400);

        $exception = ExceptionFactory::createFromResponse($response);

        static::assertSame(ApiException::class, $exception::class);
        static::assertSame('The error "UNKNOWN" occurred with the following message: Bad Request.', $exception->getMessage());
    }

    public function testCreateFromResponse501(): void
    {
        $response = $this->factory
            ->createResponse()
            ->withStatus(501);

        $exception = ExceptionFactory::createFromResponse($response);

        static::assertSame(ApiException::class, $exception::class);
        static::assertSame('The error "INTERNAL_SERVER_ERROR" occurred with the following message: An internal server error at PayPal has occurred.', $exception->getMessage());
    }

    public function testCreateFromResponse503(): void
    {
        $response = $this->factory
            ->createResponse()
            ->withStatus(503);

        $exception = ExceptionFactory::createFromResponse($response);

        static::assertSame(ApiException::class, $exception::class);
        static::assertSame('The error "SERVICE_UNAVAILABLE" occurred with the following message: PayPal is unavailable.', $exception->getMessage());
    }
}
