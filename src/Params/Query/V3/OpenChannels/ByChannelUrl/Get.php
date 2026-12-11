<?php

declare(strict_types=1);

namespace SendbirdSDK\Params\Query\V3\OpenChannels\ByChannelUrl;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    protected const bool USES_WIRE_ATTRIBUTES = false;

    public ?bool $include_operators;

    public function __construct(bool|null|\SDKGenerator\Runtime\Omitted $include_operators = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($include_operators !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->include_operators = $include_operators;
        }
        $this->validateLevel('request');
    }
}
