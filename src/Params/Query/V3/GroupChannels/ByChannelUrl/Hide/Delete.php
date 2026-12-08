<?php

declare(strict_types=1);

namespace SendbirdSDK\Params\Query\V3\GroupChannels\ByChannelUrl\Hide;

final class Delete extends \SDKGenerator\Runtime\QueryParams
{
    public const array REQUIRED_FIELDS = [
        'user_id',
    ];
    public const array OPERATION_FIELDS = [
        'query' => [
            'should_unhide_all' => 'should_unhide_all',
            'user_id' => 'user_id',
        ],
    ];

    public ?bool $should_unhide_all;
    public string $user_id;

    public function __construct(string $user_id, bool|null|\SDKGenerator\Runtime\Omitted $should_unhide_all = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($should_unhide_all !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->should_unhide_all = $should_unhide_all;
        }
        $this->user_id = $user_id;
        $this->validateLevel('request');
    }
}
