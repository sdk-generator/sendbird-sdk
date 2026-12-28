<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;
use \SendbirdSDK\Api\V3\Applications\DauApi;
use \SendbirdSDK\Headers\V3\Applications\Dau\Get as ActivityHeaders;

$app = getenv('SENDBIRD_APP_ID') ?: throw new RuntimeException('Set SENDBIRD_APP_ID.');
$token = getenv('SENDBIRD_API_TOKEN') ?: throw new RuntimeException('Set SENDBIRD_API_TOKEN.');
$connector = new Connector(
    DauApi::SERVERS[0]['url'],
    http_errors: true,
    variables: new UriParams(['app_id' => $app]),
);

$headers = new ActivityHeaders(['api-token' => $token]);
$activity = DauApi::get(headers: $headers, connector: $connector);
echo $activity->dau, " daily active users\n";
