<?php

declare(strict_types=1);

namespace SendbirdSDK\Resources\V3\OpenChannels\ByChannelUrl;

final class Operators extends \SendbirdSDK\Client
{
    private const array DELETE = [
        'method' => 'DELETE',
        'path' => '/v3/open_channels/{channel_url}/operators',
        'responseType' => '\\SendbirdSDK\\DTOs\\EmptyObjectResponse',
    ];

    /**
     * Unregister operators from an open channel
     *
     * ## Unregister operators from an open channel
     *
     * You can unregister operators in an open channel but keep them in the channel as participants using this API.
     *
     * https://sendbird.com/docs/chat/platform-api/v3/user/assigning-a-user-role/unregister-operators-from-an-open-channel#1-unregister-operators-from-an-open-channel
     *
     * `channel_url`
     * Type: string
     * Description: Specifies the URL of the channel to cancel the registration of operators.
     */
    public function delete(string $channel_url, ?\SendbirdSDK\Params\Query\V3\OpenChannels\ByChannelUrl\Operators\Delete $query = null, ?\SendbirdSDK\Headers\V3\OpenChannels\ByChannelUrl\Operators\Delete $headers = null): \SendbirdSDK\DTOs\EmptyObjectResponse
    {
        if ($query === null) {
            throw new \InvalidArgumentException('Required query parameters are absent.');
        }
        /** @var \SendbirdSDK\DTOs\EmptyObjectResponse $result */
        $result = $this->executeInputs(self::operation(self::DELETE), path: ['channel_url' => $channel_url], query: $query, headers: $headers);
        return $result;
    }

    private const array GET = [
        'method' => 'GET',
        'path' => '/v3/open_channels/{channel_url}/operators',
        'responseType' => '\\SendbirdSDK\\DTOs\\ListOperatorsResponse',
    ];

    /**
     * List operators of an open channel
     *
     * ## List operators of an open channel
     *
     * You can retrieve a list of operators of an open channel using this API.
     *
     * https://sendbird.com/docs/chat/platform-api/v3/user/assigning-a-user-role/list-operators-of-an-open-channel#1-list-operators-of-an-open-channel
     *
     * `channel_url`
     * Type: string
     * Description: Specifies the URL of the channel to retrieve a list of operators.
     */
    public function get(string $channel_url, ?\SendbirdSDK\Params\Query\V3\OpenChannels\ByChannelUrl\Operators\Get $query = null, ?\SendbirdSDK\Headers\V3\OpenChannels\ByChannelUrl\Operators\Get $headers = null): \SendbirdSDK\DTOs\ListOperatorsResponse
    {
        /** @var \SendbirdSDK\DTOs\ListOperatorsResponse $result */
        $result = $this->executeInputs(self::operation(self::GET), path: ['channel_url' => $channel_url], query: $query, headers: $headers);
        return $result;
    }

    private const array POST = [
        'method' => 'POST',
        'path' => '/v3/open_channels/{channel_url}/operators',
        'responseType' => '\\SendbirdSDK\\DTOs\\EmptyObjectResponse',
        'requestBody' => [
            'type' => '\\SendbirdSDK\\DTOs\\RegisterOperatorsToAGroupChannelRequest',
            'nullable' => false,
            'required' => false,
            'rules' => [],
        ],
    ];

    /**
     * Register operators to an open channel
     *
     * ## Register operators to an open channel
     *
     * You can register one or more operators to an open channel using this API.
     *
     * https://sendbird.com/docs/chat/platform-api/v3/user/assigning-a-user-role/register-operators-to-an-open-channel#1-register-operators-to-an-open-channel
     */
    public function post(string $channel_url, \SendbirdSDK\DTOs\RegisterOperatorsToAGroupChannelRequest|\SDKGenerator\Runtime\Omitted $body = \SDKGenerator\Runtime\Omitted::Value, ?\SendbirdSDK\Headers\V3\OpenChannels\ByChannelUrl\Operators\Post $headers = null): \SendbirdSDK\DTOs\EmptyObjectResponse
    {
        /** @var \SendbirdSDK\DTOs\EmptyObjectResponse $result */
        $result = $this->executeInputs(self::operation(self::POST), path: ['channel_url' => $channel_url], body: $body, headers: $headers);
        return $result;
    }
}
