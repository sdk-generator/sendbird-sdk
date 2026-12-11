<?php

declare(strict_types=1);

namespace SendbirdSDK\Params\Query\V3\ByChannelType\ByChannelUrl\Messages\ByMessageId\SortedMetaarray;

final class Delete extends \SDKGenerator\Runtime\QueryParams
{
    protected const bool USES_WIRE_ATTRIBUTES = false;

    public ?string $keys;

    public function __construct(string|null|\SDKGenerator\Runtime\Omitted $keys = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($keys !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->keys = $keys;
        }
        $this->validateLevel('request');
    }
}
