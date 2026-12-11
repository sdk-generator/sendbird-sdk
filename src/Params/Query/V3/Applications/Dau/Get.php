<?php

declare(strict_types=1);

namespace SendbirdSDK\Params\Query\V3\Applications\Dau;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    protected const bool USES_WIRE_ATTRIBUTES = false;

    public ?string $date;

    public function __construct(string|null|\SDKGenerator\Runtime\Omitted $date = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($date !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->date = $date;
        }
        $this->validateLevel('request');
    }
}
