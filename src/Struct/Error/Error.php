<?php declare(strict_types=1);
/*
 * (c) shopware AG <info@shopware.com>
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Shopware\PayPalSDK\Struct\Error;

use OpenApi\Attributes as OA;
use Shopware\PayPalSDK\Struct\Struct;
use Shopware\PayPalSDK\Struct\V1\Common\Link;
use Shopware\PayPalSDK\Struct\V1\Common\LinkCollection;

#[OA\Schema(schema: 'paypal_error')]
class Error extends Struct
{
    #[OA\Property(property: 'name', type: 'string')]
    protected ?string $name = null;

    #[OA\Property(property: 'message', type: 'string')]
    protected ?string $message = null;

    #[OA\Property(property: 'debug_id', type: 'string')]
    protected ?string $debugId = null;

    #[OA\Property(property: 'details', type: 'array', items: new OA\Items(ref: Detail::class))]
    protected ?DetailCollection $details = null;

    #[OA\Property(property: 'links', type: 'array', items: new OA\Items(ref: Link::class))]
    protected ?LinkCollection $links = null;

    /**
     * Only set if OAuth error occurs
     */
    #[OA\Property(property: 'error', type: 'string')]
    protected ?string $error = null;

    /**
     * Only set if OAuth error occurs
     */
    #[OA\Property(property: 'error_description', type: 'string')]
    protected ?string $errorDescription = null;

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(?string $name): void
    {
        $this->name = $name;
    }

    public function getMessage(): ?string
    {
        return $this->message;
    }

    public function setMessage(?string $message): void
    {
        $this->message = $message;
    }

    public function getDebugId(): ?string
    {
        return $this->debugId;
    }

    public function setDebugId(?string $debugId): void
    {
        $this->debugId = $debugId;
    }

    public function getDetails(): DetailCollection
    {
        return $this->details ??= new DetailCollection();
    }

    public function setDetails(?DetailCollection $details): void
    {
        $this->details = $details;
    }

    public function getLinks(): LinkCollection
    {
        return $this->links ??= new LinkCollection();
    }

    public function setLinks(?LinkCollection $links): void
    {
        $this->links = $links;
    }

    public function getError(): ?string
    {
        return $this->error;
    }

    public function setError(?string $error): void
    {
        $this->error = $error;
    }

    public function getErrorDescription(): ?string
    {
        return $this->errorDescription;
    }

    public function setErrorDescription(?string $errorDescription): void
    {
        $this->errorDescription = $errorDescription;
    }
}
