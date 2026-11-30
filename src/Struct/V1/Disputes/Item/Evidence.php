<?php declare(strict_types=1);
/*
 * (c) shopware AG <info@shopware.com>
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Shopware\PayPalSDK\Struct\V1\Disputes\Item;

use OpenApi\Attributes as OA;
use Shopware\PayPalSDK\Struct\Pattern;
use Shopware\PayPalSDK\Struct\Struct;
use Shopware\PayPalSDK\Struct\V1\Disputes\Item\Evidence\Document;
use Shopware\PayPalSDK\Struct\V1\Disputes\Item\Evidence\DocumentCollection;
use Shopware\PayPalSDK\Struct\V1\Disputes\Item\Evidence\EvidenceInfo;

#[OA\Schema(schema: 'paypal_v1_disputes_item_evidence', required: ['evidence_type', 'notes'])]
class Evidence extends Struct
{
    #[OA\Property(property: 'evidence_type', type: 'string', minLength: 1, maxLength: 255, pattern: Pattern::UPPER_ALNUM_UNDERSCORE)]
    protected string $evidenceType;

    #[OA\Property(property: 'evidence_info', ref: EvidenceInfo::class)]
    protected ?EvidenceInfo $evidenceInfo = null;

    #[OA\Property(property: 'documents', type: 'array', items: new OA\Items(ref: Document::class), minItems: 1, maxItems: 100)]
    protected ?DocumentCollection $documents = null;

    #[OA\Property(property: 'notes', type: 'string', minLength: 1, maxLength: 2000, pattern: Pattern::MULTILINE_TEXT)]
    protected string $notes;

    #[OA\Property(property: 'item_id', type: 'string', minLength: 1, maxLength: 255, pattern: Pattern::ALNUM)]
    protected ?string $itemId = null;

    public function getEvidenceType(): string
    {
        return $this->evidenceType;
    }

    public function setEvidenceType(string $evidenceType): void
    {
        $this->evidenceType = $evidenceType;
    }

    public function getEvidenceInfo(): ?EvidenceInfo
    {
        return $this->evidenceInfo;
    }

    public function setEvidenceInfo(?EvidenceInfo $evidenceInfo): void
    {
        $this->evidenceInfo = $evidenceInfo;
    }

    public function getDocuments(): DocumentCollection
    {
        return $this->documents ??= new DocumentCollection();
    }

    public function setDocuments(?DocumentCollection $documents): void
    {
        $this->documents = $documents;
    }

    public function getNotes(): string
    {
        return $this->notes;
    }

    public function setNotes(string $notes): void
    {
        $this->notes = $notes;
    }

    public function getItemId(): ?string
    {
        return $this->itemId;
    }

    public function setItemId(?string $itemId): void
    {
        $this->itemId = $itemId;
    }
}
