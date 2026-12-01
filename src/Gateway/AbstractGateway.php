<?php declare(strict_types=1);
/*
 * (c) shopware AG <info@shopware.com>
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Shopware\PayPalSDK\Gateway;

use Http\Discovery\Psr18Client;
use Psr\Http\Client\ClientExceptionInterface;
use Psr\Http\Client\ClientInterface;
use Shopware\PayPalSDK\Contract\Context\ApiContextInterface;
use Shopware\PayPalSDK\Contract\Gateway\GatewayInterface;
use Shopware\PayPalSDK\Contract\Gateway\TokenGatewayInterface;
use Shopware\PayPalSDK\Contract\RequestServiceInterface;
use Shopware\PayPalSDK\Exception\ApiException;
use Shopware\PayPalSDK\RequestService;
use Shopware\PayPalSDK\Struct\Collection;
use Shopware\PayPalSDK\Struct\Struct;

abstract class AbstractGateway implements GatewayInterface
{
    public function __construct(
        protected readonly ClientInterface $client = new Psr18Client(),
        protected readonly TokenGatewayInterface $tokenGateway = new TokenGateway(),
        protected readonly RequestServiceInterface $requestService = new RequestService(),
    ) {}

    /**
     * @template T of Struct
     *
     * @param class-string<T>|null $responseClass
     *
     * @throws ApiException|ClientExceptionInterface|\JsonException|\LogicException
     *
     * @return ($responseClass is null ? null : T)
     */
    protected function request(string $method, string $path, Struct|Collection|null $body, ?string $responseClass, ApiContextInterface $context): ?Struct
    {
        $response = $this->requestWithOptionalResponse($method, $path, $body, $responseClass, $context);

        if ($responseClass !== null && $response === null) {
            throw new \LogicException('Expected response content for deserializing into ' . $responseClass);
        }

        return $response;
    }

    /**
     * @template T of Struct
     *
     * @param class-string<T>|null $responseClass
     *
     * @throws ApiException|ClientExceptionInterface|\JsonException|\LogicException
     *
     * @return ($responseClass is null ? null : T|null)
     */
    protected function requestWithOptionalResponse(string $method, string $path, Struct|Collection|null $body, ?string $responseClass, ApiContextInterface $context): ?Struct
    {
        $content = $this->requestAuthenticated($method, $path, $body, $context);

        return $responseClass !== null && $content !== null ? $responseClass::from($content) : null;
    }

    /**
     * @return array<mixed>|null
     */
    private function requestAuthenticated(string $method, string $path, Struct|Collection|null $body, ApiContextInterface $context, ?ApiException $rejection = null): ?array
    {
        $token = $this->tokenGateway->getToken($context, $rejection !== null);

        if ($rejection && $token->isCached()) {
            // requested cache refresh, but got a cached token again, implementation not up-to-date
            throw $rejection;
        }

        $request = $this->requestService->createRequest($method, $path, $context)
            ->withHeader('Authorization', \sprintf('%s %s', $token->getTokenType(), $token->getAccessToken()));

        if ($body) {
            $request = $this->requestService->withBody($request, $body);
        }

        try {
            $response = $this->client->sendRequest($request);

            return $this->requestService->handleResponse($response);
        } catch (ApiException $e) {
            // PayPal sends `invalid_token`, but its docs print `INVALID_TOKEN`
            if (!$rejection && $token->isCached() && $e->is(ApiException::CODE_INVALID_TOKEN, 'INVALID_TOKEN')) {
                return $this->requestAuthenticated($method, $path, $body, $context, $e);
            }

            throw $e;
        }
    }
}
