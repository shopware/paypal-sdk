<?php declare(strict_types=1);
/*
 * (c) shopware AG <info@shopware.com>
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Shopware\PayPalSDK\Struct\V1\MerchantIntegrations;

use OpenApi\Attributes as OA;
use Shopware\PayPalSDK\Struct\Struct;
use Shopware\PayPalSDK\Struct\V1\MerchantIntegrations\OauthIntegration\OauthThirdParty;
use Shopware\PayPalSDK\Struct\V1\MerchantIntegrations\OauthIntegration\OauthThirdPartyCollection;

#[OA\Schema(
    schema: 'paypal_v1_merchant_integrations_oauth_integration',
    required: ['integration_method', 'integration_type']
)]
class OauthIntegration extends Struct
{
    #[OA\Property(property: 'integration_method', type: 'string')]
    protected string $integrationMethod;

    #[OA\Property(property: 'integration_type', type: 'string')]
    protected string $integrationType;

    #[OA\Property(property: 'status', type: 'string')]
    protected ?string $status = null;

    #[OA\Property(property: 'oauth_third_party', type: 'array', items: new OA\Items(ref: OauthThirdParty::class))]
    protected ?OauthThirdPartyCollection $oauthThirdParty = null;

    public function getIntegrationMethod(): string
    {
        return $this->integrationMethod;
    }

    public function setIntegrationMethod(string $integrationMethod): void
    {
        $this->integrationMethod = $integrationMethod;
    }

    public function getIntegrationType(): string
    {
        return $this->integrationType;
    }

    public function setIntegrationType(string $integrationType): void
    {
        $this->integrationType = $integrationType;
    }

    public function getStatus(): ?string
    {
        return $this->status;
    }

    public function setStatus(?string $status): void
    {
        $this->status = $status;
    }

    public function getOauthThirdParty(): OauthThirdPartyCollection
    {
        return $this->oauthThirdParty ??= new OauthThirdPartyCollection();
    }

    public function setOauthThirdParty(?OauthThirdPartyCollection $oauthThirdParty): void
    {
        $this->oauthThirdParty = $oauthThirdParty;
    }
}
