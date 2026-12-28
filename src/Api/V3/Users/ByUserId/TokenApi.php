<?php
declare(strict_types=1);

namespace SendbirdSDK\Api\V3\Users\ByUserId;

use \UnexpectedValueException;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;
use \SendbirdSDK\SendbirdSDK;
use \SendbirdSDK\DTOs\{CreateUserTokenRequest, CreateUserTokenResponse};
use \SendbirdSDK\Headers\V3\Users\ByUserId\Token\Post;

final class TokenApi extends SendbirdSDK
{
    public static function postByUserId(
        string $user_id,
        CreateUserTokenRequest|null $body = null,
        Post $headers = new Post(),
        ?Connector $connector = null,
    ): CreateUserTokenResponse {
        return self::call(
            method: Methods::POST,
            uri: '/v3/users/{user_id}/token',
            path: new UriParams(['user_id' => $user_id]),
            headers: $headers,
            body: $body,
            contentType: 'application/json',
            auth: [],
            responses: [200 => CreateUserTokenResponse::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
