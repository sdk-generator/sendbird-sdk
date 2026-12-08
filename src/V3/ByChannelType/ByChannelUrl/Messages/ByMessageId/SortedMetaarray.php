<?php

declare(strict_types=1);

namespace SendbirdSDK\V3\ByChannelType\ByChannelUrl\Messages\ByMessageId;

final class SortedMetaarray extends \SendbirdSDK\SendbirdPlatformSDK
{
    /** DELETE /v3/{channel_type}/{channel_url}/messages/{message_id}/sorted_metaarray [operationId: removeExtraDataFromAMessage] */
    /**
     * Remove extra data from a message
     *
     * ## Remove extra data from a message
     *
     * Removes specific items from a message by their keys.
     *
     * https://sendbird.com/docs/chat/platform-api/v3/message/messaging-basics/message-remove-metadata#1-remove-metadata
     * ----------------------------
     */
    public static function delete(\SendbirdSDK\PathParams\V3\ByChannelType\ByChannelUrl\Messages\ByMessageId\SortedMetaarray $identifier, ?\SendbirdSDK\Params\Query\V3\ByChannelType\ByChannelUrl\Messages\ByMessageId\SortedMetaarray\Delete $query = null, ?\SendbirdSDK\Headers\V3\ByChannelType\ByChannelUrl\Messages\ByMessageId\SortedMetaarray\Delete $headers = null): \SendbirdSDK\DTOs\EmptyObjectResponse
    {
        return self::client()->resource(\SendbirdSDK\Resources\V3\ByChannelType\ByChannelUrl\Messages\ByMessageId\SortedMetaarray::class)->delete($identifier, $query, $headers);
    }

    /** POST /v3/{channel_type}/{channel_url}/messages/{message_id}/sorted_metaarray [operationId: addExtraDataToAMessage] */
    /**
     * Add extra data to a message
     *
     * ## Add extra data to a message
     *
     * Adds one or more key-values items which store additional information for a message.
     *
     * https://sendbird.com/docs/chat/platform-api/v3/message/messaging-basics/message-add-metadata#1-add-metadata
     * ----------------------------
     */
    public static function post(\SendbirdSDK\PathParams\V3\ByChannelType\ByChannelUrl\Messages\ByMessageId\SortedMetaarray $identifier, \SendbirdSDK\DTOs\Add\ExtraDataToAMessage\Request|\SDKGenerator\Runtime\Omitted $body = \SDKGenerator\Runtime\Omitted::Value, ?\SendbirdSDK\Headers\V3\ByChannelType\ByChannelUrl\Messages\ByMessageId\SortedMetaarray\Post $headers = null): \SendbirdSDK\DTOs\Add\ExtraDataToAMessage\Response
    {
        return self::client()->resource(\SendbirdSDK\Resources\V3\ByChannelType\ByChannelUrl\Messages\ByMessageId\SortedMetaarray::class)->post($identifier, $body, $headers);
    }

    /** PUT /v3/{channel_type}/{channel_url}/messages/{message_id}/sorted_metaarray [operationId: updateExtraDataInAMessage] */
    /**
     * Update extra data in a message
     *
     * ## Update extra data in a message
     *
     * Updates the values of specific items by their keys.
     *
     * https://sendbird.com/docs/chat/platform-api/v3/message/messaging-basics/message-update-metadata#1-update-metadata
     * ----------------------------
     */
    public static function put(\SendbirdSDK\PathParams\V3\ByChannelType\ByChannelUrl\Messages\ByMessageId\SortedMetaarray $identifier, \SendbirdSDK\DTOs\Update\ExtraDataInAMessage\Request|\SDKGenerator\Runtime\Omitted $body = \SDKGenerator\Runtime\Omitted::Value, ?\SendbirdSDK\Headers\V3\ByChannelType\ByChannelUrl\Messages\ByMessageId\SortedMetaarray\Put $headers = null): \SendbirdSDK\DTOs\Update\ExtraDataInAMessage\Response
    {
        return self::client()->resource(\SendbirdSDK\Resources\V3\ByChannelType\ByChannelUrl\Messages\ByMessageId\SortedMetaarray::class)->put($identifier, $body, $headers);
    }
}
