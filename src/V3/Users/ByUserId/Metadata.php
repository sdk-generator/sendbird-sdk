<?php

declare(strict_types=1);

namespace SendbirdSDK\V3\Users\ByUserId;

final class Metadata extends \SendbirdSDK\SendbirdPlatformSDK
{
    /** DELETE /v3/users/{user_id}/metadata [operationId: deleteUserAllMetadata] */
    /**
     * Delete user metadata
     *
     * ## Delete metadata You can delete a specific or all metadata of a user. Metadata stores additional user information such as their preference settings.
     * https://sendbird.com/docs/chat/platform-api/v3/user/managing-metadata/user-delete-metadata
     */
    public static function delete(string $user_id, ?\SendbirdSDK\Headers\V3\Users\ByUserId\Metadata\Delete $headers = null): \SendbirdSDK\DTOs\EmptyObjectResponse
    {
        return self::client()->resource(\SendbirdSDK\Resources\V3\Users\ByUserId\Metadata::class)->delete($user_id, $headers);
    }

    /** POST /v3/users/{user_id}/metadata [operationId: createUserMetadata] */
    /**
     * Create user metadata
     *
     * ## Create metadata When creating new items of the user metadata. https://sendbird.com/docs/chat/platform-api/v3/user/managing-metadata/user-create-metadata
     */
    public static function post(string $user_id, \SendbirdSDK\DTOs\Create\UserMetadata\Request|\SDKGenerator\Runtime\Omitted $body = \SDKGenerator\Runtime\Omitted::Value, ?\SendbirdSDK\Headers\V3\Users\ByUserId\Metadata\Post $headers = null): \SendbirdSDK\DTOs\View\AUserMetadata\Response
    {
        return self::client()->resource(\SendbirdSDK\Resources\V3\Users\ByUserId\Metadata::class)->post($user_id, $body, $headers);
    }

    /** PUT /v3/users/{user_id}/metadata [operationId: updateUserMetadata] */
    /**
     * Update user metadata
     *
     * ## Update metadata When updating existing items of the user metadata by their keys or adding new items to the metadata
     * https://sendbird.com/docs/chat/platform-api/v3/user/managing-metadata/user-update-metadata
     */
    public static function put(string $user_id, \SendbirdSDK\DTOs\Update\UserMetadata\Request|\SDKGenerator\Runtime\Omitted $body = \SDKGenerator\Runtime\Omitted::Value, ?\SendbirdSDK\Headers\V3\Users\ByUserId\Metadata\Put $headers = null): \SendbirdSDK\DTOs\Update\UserMetadata\Response
    {
        return self::client()->resource(\SendbirdSDK\Resources\V3\Users\ByUserId\Metadata::class)->put($user_id, $body, $headers);
    }

    /** DELETE /v3/users/{user_id}/metadata/{key} [operationId: deleteSpecificUserMetadata] */
    /**
     * Delete user metadata
     *
     * ## Delete metadata
     * https://sendbird.com/docs/chat/platform-api/v3/user/managing-metadata/user-delete-metadata
     */
    public static function deleteByKey(\SendbirdSDK\PathParams\V3\Users\ByUserId\Metadata\ByKey $identifier, ?\SendbirdSDK\Headers\V3\Users\ByUserId\Metadata\ByKey\Delete $headers = null): \SendbirdSDK\DTOs\EmptyObjectResponse
    {
        return self::client()->resource(\SendbirdSDK\Resources\V3\Users\ByUserId\Metadata::class)->deleteByKey($identifier, $headers);
    }

    /** GET /v3/users/{user_id}/metadata/{key} [operationId: viewSpecificUserMetadata] */
    /**
     * Get specific user metadata
     *
     * ## Get metadata
     * https://sendbird.com/docs/chat/platform-api/v3/user/managing-metadata/user-get-metadata
     */
    public static function getByKey(\SendbirdSDK\PathParams\V3\Users\ByUserId\Metadata\ByKey $identifier, ?\SendbirdSDK\Headers\V3\Users\ByUserId\Metadata\ByKey\Get $headers = null): \SendbirdSDK\DTOs\View\AUserMetadata\Response
    {
        return self::client()->resource(\SendbirdSDK\Resources\V3\Users\ByUserId\Metadata::class)->getByKey($identifier, $headers);
    }

    /** PUT /v3/users/{user_id}/metadata/{key} [operationId: updateSpecificUserMetadata] */
    /**
     * Update specific user metadata
     *
     * ## Update metadata
     * https://sendbird.com/docs/chat/platform-api/v3/user/managing-metadata/user-update-metadata
     */
    public static function putByKey(\SendbirdSDK\PathParams\V3\Users\ByUserId\Metadata\ByKey $identifier, \SendbirdSDK\DTOs\Update\SpecificUserMetadata\Request|\SDKGenerator\Runtime\Omitted $body = \SDKGenerator\Runtime\Omitted::Value, ?\SendbirdSDK\Headers\V3\Users\ByUserId\Metadata\ByKey\Put $headers = null): \SendbirdSDK\DTOs\Update\UserMetadata\Response
    {
        return self::client()->resource(\SendbirdSDK\Resources\V3\Users\ByUserId\Metadata::class)->putByKey($identifier, $body, $headers);
    }
}
