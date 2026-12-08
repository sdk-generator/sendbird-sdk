<?php

declare(strict_types=1);

namespace SendbirdSDK\Params\Query\V3\Users;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array OPERATION_FIELDS = [
        'query' => [
            'active_mode' => 'active_mode',
            'limit' => 'limit',
            'metadatakey' => 'metadatakey',
            'metadatavalues_in' => 'metadatavalues_in',
            'nickname' => 'nickname',
            'nickname_startswith' => 'nickname_startswith',
            'show_bot' => 'show_bot',
            'token' => 'token',
            'user_ids' => 'user_ids',
        ],
    ];

    public ?\SendbirdSDK\Enums\V3\Users\Get\Query\ActiveModeEnum $active_mode;
    public ?int $limit;
    public ?string $metadatakey;
    public ?string $metadatavalues_in;
    public ?string $nickname;
    public ?string $nickname_startswith;
    public ?bool $show_bot;
    public ?string $token;
    public ?string $user_ids;

    public function __construct(\SendbirdSDK\Enums\V3\Users\Get\Query\ActiveModeEnum|null|\SDKGenerator\Runtime\Omitted $active_mode = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $limit = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $metadatakey = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $metadatavalues_in = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $nickname = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $nickname_startswith = \SDKGenerator\Runtime\Omitted::Value, bool|null|\SDKGenerator\Runtime\Omitted $show_bot = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $token = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $user_ids = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($active_mode !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->active_mode = $active_mode;
        }
        if ($limit !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->limit = $limit;
        }
        if ($metadatakey !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->metadatakey = $metadatakey;
        }
        if ($metadatavalues_in !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->metadatavalues_in = $metadatavalues_in;
        }
        if ($nickname !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->nickname = $nickname;
        }
        if ($nickname_startswith !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->nickname_startswith = $nickname_startswith;
        }
        if ($show_bot !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->show_bot = $show_bot;
        }
        if ($token !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->token = $token;
        }
        if ($user_ids !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->user_ids = $user_ids;
        }
        $this->validateLevel('request');
    }
}
