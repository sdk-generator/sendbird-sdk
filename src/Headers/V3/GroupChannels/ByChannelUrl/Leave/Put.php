<?php

declare(strict_types=1);

namespace SendbirdSDK\Headers\V3\GroupChannels\ByChannelUrl\Leave;

final class Put extends \SDKGenerator\Runtime\Headers
{
    #[\SDKGenerator\Runtime\Wire('Api-Token')]
    public ?string $ApiToken;

    public function __construct(string|null|\SDKGenerator\Runtime\Omitted $ApiToken = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($ApiToken !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->ApiToken = $ApiToken;
        }
        $this->validateLevel('request');
    }
}
