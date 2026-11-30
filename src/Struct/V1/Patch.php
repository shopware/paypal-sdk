<?php declare(strict_types=1);
/*
 * (c) shopware AG <info@shopware.com>
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Shopware\PayPalSDK\Struct\V1;

use OpenApi\Attributes as OA;
use Shopware\PayPalSDK\Struct\Struct;

#[OA\Schema(schema: 'paypal_v1_patch', required: ['op', 'path'])]
class Patch extends Struct
{
    public const string OPERATION_ADD = 'add';
    public const string OPERATION_REPLACE = 'replace';
    public const string OPERATION_REMOVE = 'remove';
    public const string OPERATION_MOVE = 'move';
    public const string OPERATION_COPY = 'copy';
    public const string OPERATION_TEST = 'test';

    #[OA\Property(property: 'op', type: 'string', enum: [self::OPERATION_ADD, self::OPERATION_REPLACE, self::OPERATION_REMOVE, self::OPERATION_MOVE, self::OPERATION_COPY, self::OPERATION_TEST])]
    protected string $op;

    #[OA\Property(property: 'path', type: 'string')]
    protected string $path;

    /** @var mixed[]|string */
    #[OA\Property(property: 'value', nullable: false, oneOf: [
        new OA\Schema(type: 'string'),
        new OA\Schema(type: 'array', items: new OA\Items(type: 'mixed')),
    ])]
    protected array|string|null $value = null;

    public function getOp(): string
    {
        return $this->op;
    }

    public function setOp(string $op): void
    {
        $this->op = $op;
    }

    public function getPath(): string
    {
        return $this->path;
    }

    public function setPath(string $path): void
    {
        $this->path = $path;
    }

    /**
     * @return mixed[]|string
     */
    public function getValue(): array|string|null
    {
        return $this->value;
    }

    /**
     * @param mixed[]|string $value
     */
    public function setValue(array|string|null $value): void
    {
        $this->value = $value;
    }
}
