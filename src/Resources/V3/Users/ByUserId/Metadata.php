<?php

declare(strict_types=1);

namespace SendbirdSDK\Resources\V3\Users\ByUserId;

final class Metadata extends \SendbirdSDK\Client
{
    private const array DELETE = [
        'method' => 'DELETE',
        'path' => '/v3/users/{user_id}/metadata',
        'responseType' => '\\stdClass',
    ];

    /**
     * Delete user metadata
     *
     * ## Delete metadata You can delete a specific or all metadata of a user. Metadata stores additional user information such as their preference settings.
     * https://sendbird.com/docs/chat/platform-api/v3/user/managing-metadata/user-delete-metadata
     */
    public function delete(string $user_id, ?\SendbirdSDK\Headers\V3\Users\ByUserId\Metadata\Delete $headers = null): \stdClass
    {
        /** @var \stdClass $result */
        $result = $this->executeInputs(self::operation(self::DELETE), path: ['user_id' => $user_id], headers: $headers);
        return $result;
    }

    private const array POST = [
        'method' => 'POST',
        'path' => '/v3/users/{user_id}/metadata',
        'responseType' => '\\stdClass',
        'requestBody' => [
            'type' => '\\SendbirdSDK\\DTOs\\Create\\UserMetadata\\Request',
            'nullable' => false,
            'required' => false,
            'rules' => [],
        ],
    ];

    /**
     * Create user metadata
     *
     * ## Create metadata When creating new items of the user metadata. https://sendbird.com/docs/chat/platform-api/v3/user/managing-metadata/user-create-metadata
     */
    public function post(string $user_id, \SendbirdSDK\DTOs\Create\UserMetadata\Request|\SDKGenerator\Runtime\Omitted $body = \SDKGenerator\Runtime\Omitted::Value, ?\SendbirdSDK\Headers\V3\Users\ByUserId\Metadata\Post $headers = null): \stdClass
    {
        /** @var \stdClass $result */
        $result = $this->executeInputs(self::operation(self::POST), path: ['user_id' => $user_id], body: $body, headers: $headers);
        return $result;
    }

    private const array PUT = [
        'method' => 'PUT',
        'path' => '/v3/users/{user_id}/metadata',
        'responseType' => '\\stdClass',
        'requestBody' => [
            'type' => '\\SendbirdSDK\\DTOs\\Update\\UserMetadata\\Request',
            'nullable' => false,
            'required' => false,
            'rules' => [],
        ],
    ];

    /**
     * Update user metadata
     *
     * ## Update metadata When updating existing items of the user metadata by their keys or adding new items to the metadata
     * https://sendbird.com/docs/chat/platform-api/v3/user/managing-metadata/user-update-metadata
     */
    public function put(string $user_id, \SendbirdSDK\DTOs\Update\UserMetadata\Request|\SDKGenerator\Runtime\Omitted $body = \SDKGenerator\Runtime\Omitted::Value, ?\SendbirdSDK\Headers\V3\Users\ByUserId\Metadata\Put $headers = null): \stdClass
    {
        /** @var \stdClass $result */
        $result = $this->executeInputs(self::operation(self::PUT), path: ['user_id' => $user_id], body: $body, headers: $headers);
        return $result;
    }

    private const array DELETE_BY_KEY = [
        'method' => 'DELETE',
        'path' => '/v3/users/{user_id}/metadata/{key}',
        'responseType' => '\\stdClass',
    ];

    /**
     * Delete user metadata
     *
     * ## Delete metadata
     * https://sendbird.com/docs/chat/platform-api/v3/user/managing-metadata/user-delete-metadata
     */
    public function deleteByKey(\SendbirdSDK\PathParams\V3\Users\ByUserId\Metadata\ByKey $identifier, ?\SendbirdSDK\Headers\V3\Users\ByUserId\Metadata\ByKey\Delete $headers = null): \stdClass
    {
        /** @var \stdClass $result */
        $result = $this->executeInputs(self::operation(self::DELETE_BY_KEY), path: $identifier, headers: $headers);
        return $result;
    }

    private const array GET_BY_KEY = [
        'method' => 'GET',
        'path' => '/v3/users/{user_id}/metadata/{key}',
        'responseType' => '\\stdClass',
    ];

    /**
     * Get specific user metadata
     *
     * ## Get metadata
     * https://sendbird.com/docs/chat/platform-api/v3/user/managing-metadata/user-get-metadata
     */
    public function getByKey(\SendbirdSDK\PathParams\V3\Users\ByUserId\Metadata\ByKey $identifier, ?\SendbirdSDK\Headers\V3\Users\ByUserId\Metadata\ByKey\Get $headers = null): \stdClass
    {
        /** @var \stdClass $result */
        $result = $this->executeInputs(self::operation(self::GET_BY_KEY), path: $identifier, headers: $headers);
        return $result;
    }

    private const array PUT_BY_KEY = [
        'method' => 'PUT',
        'path' => '/v3/users/{user_id}/metadata/{key}',
        'responseType' => '\\stdClass',
        'requestBody' => [
            'type' => '\\SendbirdSDK\\DTOs\\Update\\SpecificUserMetadata\\Request',
            'nullable' => false,
            'required' => false,
            'rules' => [],
        ],
    ];

    /**
     * Update specific user metadata
     *
     * ## Update metadata
     * https://sendbird.com/docs/chat/platform-api/v3/user/managing-metadata/user-update-metadata
     */
    public function putByKey(\SendbirdSDK\PathParams\V3\Users\ByUserId\Metadata\ByKey $identifier, \SendbirdSDK\DTOs\Update\SpecificUserMetadata\Request|\SDKGenerator\Runtime\Omitted $body = \SDKGenerator\Runtime\Omitted::Value, ?\SendbirdSDK\Headers\V3\Users\ByUserId\Metadata\ByKey\Put $headers = null): \stdClass
    {
        /** @var \stdClass $result */
        $result = $this->executeInputs(self::operation(self::PUT_BY_KEY), path: $identifier, body: $body, headers: $headers);
        return $result;
    }
}
