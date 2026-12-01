<?php declare(strict_types=1);
/*
 * (c) shopware AG <info@shopware.com>
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Shopware\PayPalSDK\Struct\V2\Order\PaymentSource;

use OpenApi\Attributes as OA;
use Shopware\PayPalSDK\Struct\Struct;
use Shopware\PayPalSDK\Struct\V2\Order\PaymentSource\Common\ExperienceContext;

abstract class AbstractPaymentSource extends Struct
{
    #[OA\Property(property: 'experience_context', ref: ExperienceContext::class)]
    protected ?ExperienceContext $experienceContext = null;

    public function getExperienceContext(): ?ExperienceContext
    {
        return $this->experienceContext;
    }

    public function setExperienceContext(?ExperienceContext $experienceContext): void
    {
        $this->experienceContext = $experienceContext;
    }
}
