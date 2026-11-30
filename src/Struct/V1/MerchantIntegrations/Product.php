<?php declare(strict_types=1);
/*
 * (c) shopware AG <info@shopware.com>
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Shopware\PayPalSDK\Struct\V1\MerchantIntegrations;

use OpenApi\Attributes as OA;
use Shopware\PayPalSDK\Struct\Struct;

#[OA\Schema(
    schema: 'paypal_v1_merchant_integrations_product',
    required: ['name'],
)]
class Product extends Struct
{
    public const string VETTING_STATUS_APPROVED = 'APPROVED';
    public const string VETTING_STATUS_SUBSCRIBED = 'SUBSCRIBED';

    #[OA\Property(property: 'name', type: 'string')]
    protected string $name;

    #[OA\Property(property: 'vetting_status', type: 'string')]
    protected ?string $vettingStatus = null;

    #[OA\Property(property: 'status', type: 'string')]
    protected ?string $status = null;

    /** @var string[] */
    #[OA\Property(property: 'capabilities', type: 'array', items: new OA\Items(type: 'string'))]
    protected ?array $capabilities = null;

    public function getName(): string
    {
        return $this->name;
    }

    public function setName(string $name): void
    {
        $this->name = $name;
    }

    public function getVettingStatus(): ?string
    {
        return $this->vettingStatus;
    }

    public function setVettingStatus(?string $vettingStatus): void
    {
        $this->vettingStatus = $vettingStatus;
    }

    public function getStatus(): ?string
    {
        return $this->status;
    }

    public function setStatus(?string $status): void
    {
        $this->status = $status;
    }

    /**
     * @return string[]
     */
    public function getCapabilities(): array
    {
        return $this->capabilities ?? [];
    }

    /**
     * @param string[] $capabilities
     */
    public function setCapabilities(?array $capabilities): void
    {
        $this->capabilities = $capabilities;
    }
}
