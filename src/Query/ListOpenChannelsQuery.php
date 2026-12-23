<?php
declare(strict_types=1);

namespace SendbirdSDK\Query;

use \SDKRuntime\Request\QueryParams;

final class ListOpenChannelsQuery extends QueryParams
{
    public string $channel_urls;

    public string $custom_types;

    public int $limit;

    public string $name_contains;

    public bool $show_frozen;

    public bool $show_metadata;

    public string $token;

    public string $url_contains;
}
