<?php declare(strict_types=1);
/*
 * (c) shopware AG <info@shopware.com>
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Shopware\PayPalSDK\Exception;

use Psr\Http\Message\ResponseInterface;
use Shopware\PayPalSDK\Struct\Error\Error;

class ExceptionFactory
{
    public static function createFromResponse(ResponseInterface $response): ApiException
    {
        $content = \json_decode((string) $response->getBody(), true) ?: [];
        $error = self::readError(\is_array($content) ? $content : [], $response) ?? self::errorFromStatus($response);
        // an OAuth error has the debug ID only in the header
        $debugId = $response->getHeaderLine('PayPal-Debug-Id') ?: $error->getDebugId();
        $arguments = [
            'errorCode' => $error->getName() ?? '',
            'reason' => $error->getMessage() ?? '',
            'response' => $response,
            'debugId' => $debugId,
            'links' => $error->getLinks(),
            'details' => $error->getDetails(),
        ];

        return match ($response->getStatusCode()) {
            // PayPal answers a malformed client token domain with 401 `invalid_domain`, although the credentials are fine
            401 => $error->getName() === ApiException::CODE_INVALID_DOMAIN ? new ApiException(...$arguments) : new OAuthApiException(...$arguments),
            429 => new RetryAfterApiException(...$arguments, retryAfter: $response->getHeaderLine('Retry-After') ?: null),
            default => new ApiException(...$arguments),
        };
    }

    /**
     * Reads a REST error or an OAuth error, whose code becomes the name.
     *
     * @param array<mixed> $content
     */
    private static function readError(array $content, ResponseInterface $response): ?Error
    {
        if (self::isOAuthError($content)) {
            return (new Error())->assign([
                'name' => $content['error'],
                'message' => $content['error_description'] ?? $response->getReasonPhrase(),
            ]);
        }

        // Non-OAuth payloads can use these names with unrelated value types.
        unset($content['error'], $content['error_description']);
        $error = (new Error())->assign($content);

        return $error->getName() && $error->getMessage() ? $error : null;
    }

    /**
     * For a body without an error, e.g. from a proxy.
     */
    private static function errorFromStatus(ResponseInterface $response): Error
    {
        return (new Error())->assign(match ($response->getStatusCode()) {
            501 => ['name' => ApiException::CODE_INTERNAL_SERVER_ERROR, 'message' => 'An internal server error at PayPal has occurred.'],
            503 => ['name' => ApiException::CODE_SERVICE_UNAVAILABLE, 'message' => 'PayPal is unavailable.'],
            default => ['name' => ApiException::CODE_UNKNOWN, 'message' => (string) $response->getBody() ?: $response->getReasonPhrase()],
        });
    }

    /**
     * RFC 6749 section 5.2 requires an error code; description and URI are optional.
     *
     * @param array<mixed> $content
     */
    private static function isOAuthError(array $content): bool
    {
        return \is_string($content['error'] ?? null)
            && $content['error'] !== ''
            && (!isset($content['error_description']) || \is_string($content['error_description']))
            && (!isset($content['error_uri']) || \is_string($content['error_uri']));
    }
}
