<?php declare(strict_types=1);
/*
 * (c) shopware AG <info@shopware.com>
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Shopware\PayPalSDK\Struct\V1;

use OpenApi\Attributes as OA;
use Shopware\PayPalSDK\Struct\Struct;

#[OA\Schema(
    schema: 'paypal_v1_token',
    required: ['access_token', 'token_type', 'expires_in', 'expire_date_time']
)]
class Token extends Struct
{
    public const float TTL_THRESHOLD_PERCENT = 0.95; // -5%

    /**
     * Scopes expressed in the form of resource URL endpoints. The value of the scope parameter
     * is expressed as a list of space-delimited, case-sensitive strings.
     */
    #[OA\Property(property: 'scope', type: 'string')]
    protected ?string $scope = null;

    #[OA\Property(property: 'nonce', type: 'string')]
    protected ?string $nonce = null;

    /**
     * The access token issued by PayPal. After the access token
     * expires (see $expiresIn), you must request a new access token.
     */
    #[OA\Property(property: 'access_token', type: 'string')]
    protected string $accessToken;

    /**
     * The type of the token issued as described in OAuth2.0 RFC6749,
     * Section 7.1. Value is case insensitive.
     */
    #[OA\Property(property: 'token_type', type: 'string')]
    protected string $tokenType;

    #[OA\Property(property: 'app_id', type: 'string')]
    protected ?string $appId = null;

    #[OA\Property(property: 'id_token', type: 'string')]
    protected ?string $idToken = null;

    /**
     * The lifetime of the access token, in seconds.
     */
    #[OA\Property(property: 'expires_in', type: 'integer')]
    protected int $expiresIn;

    /**
     * Calculated expiration date
     */
    #[OA\Property(property: 'expire_date_time', type: 'string', format: 'date-time')]
    protected \DateTimeImmutable $expireDateTime;

    /**
     * @internal
     */
    protected bool $cached = false;

    public function assign(#[\SensitiveParameter] array $data): static
    {
        $newToken = parent::assign($data);
        $newToken->cached = false;

        // Calculate the expiration date manually
        $expiresIn = (int) ($newToken->expiresIn * self::TTL_THRESHOLD_PERCENT);
        $newToken->expireDateTime = new \DateTimeImmutable("now + {$expiresIn} seconds", new \DateTimeZone('UTC'));

        return $newToken;
    }

    public function getScope(): ?string
    {
        return $this->scope;
    }

    public function setScope(?string $scope): void
    {
        $this->scope = $scope;
    }

    public function getNonce(): ?string
    {
        return $this->nonce;
    }

    public function setNonce(?string $nonce): void
    {
        $this->nonce = $nonce;
    }

    public function getAccessToken(): string
    {
        return $this->accessToken;
    }

    public function setAccessToken(string $accessToken): void
    {
        $this->accessToken = $accessToken;
    }

    public function getTokenType(): string
    {
        return $this->tokenType;
    }

    public function setTokenType(string $tokenType): void
    {
        $this->tokenType = $tokenType;
    }

    public function getAppId(): ?string
    {
        return $this->appId;
    }

    public function setAppId(?string $appId): void
    {
        $this->appId = $appId;
    }

    public function getIdToken(): ?string
    {
        return $this->idToken;
    }

    public function setIdToken(?string $idToken): void
    {
        $this->idToken = $idToken;
    }

    public function getExpiresIn(): int
    {
        return $this->expiresIn;
    }

    public function setExpiresIn(int $expiresIn): void
    {
        $this->expiresIn = $expiresIn;
    }

    public function getExpireDateTime(): \DateTimeImmutable
    {
        return $this->expireDateTime;
    }

    public function setExpireDateTime(\DateTimeImmutable $expireDateTime): void
    {
        $this->expireDateTime = $expireDateTime;
    }

    /**
     * @internal
     */
    public function isCached(): bool
    {
        return $this->cached;
    }

    /**
     * @internal
     */
    public function setCached(bool $cached): void
    {
        $this->cached = $cached;
    }

    /**
     * @return array<mixed>
     */
    public function __debugInfo(): array
    {
        return [];
    }

    public function jsonSerialize(): array
    {
        return [];
    }
}
