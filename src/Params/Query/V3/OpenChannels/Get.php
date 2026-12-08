<?php

declare(strict_types=1);

namespace SendbirdSDK\Params\Query\V3\OpenChannels;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array OPERATION_FIELDS = [
        'query' => [
            'channel_urls' => 'channel_urls',
            'custom_types' => 'custom_types',
            'limit' => 'limit',
            'name_contains' => 'name_contains',
            'show_frozen' => 'show_frozen',
            'show_metadata' => 'show_metadata',
            'token' => 'token',
            'url_contains' => 'url_contains',
        ],
    ];

    public ?string $channel_urls;
    public ?string $custom_types;
    public ?int $limit;
    public ?string $name_contains;
    public ?bool $show_frozen;
    public ?bool $show_metadata;
    public ?string $token;
    public ?string $url_contains;

    public function __construct(string|null|\SDKGenerator\Runtime\Omitted $channel_urls = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $custom_types = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $limit = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $name_contains = \SDKGenerator\Runtime\Omitted::Value, bool|null|\SDKGenerator\Runtime\Omitted $show_frozen = \SDKGenerator\Runtime\Omitted::Value, bool|null|\SDKGenerator\Runtime\Omitted $show_metadata = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $token = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $url_contains = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($channel_urls !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->channel_urls = $channel_urls;
        }
        if ($custom_types !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->custom_types = $custom_types;
        }
        if ($limit !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->limit = $limit;
        }
        if ($name_contains !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->name_contains = $name_contains;
        }
        if ($show_frozen !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->show_frozen = $show_frozen;
        }
        if ($show_metadata !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->show_metadata = $show_metadata;
        }
        if ($token !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->token = $token;
        }
        if ($url_contains !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->url_contains = $url_contains;
        }
        $this->validateLevel('request');
    }
}
