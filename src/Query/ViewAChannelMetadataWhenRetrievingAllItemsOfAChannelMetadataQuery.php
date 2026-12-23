<?php
declare(strict_types=1);

namespace SendbirdSDK\Query;

use \SDKRuntime\Request\QueryParams;

final class ViewAChannelMetadataWhenRetrievingAllItemsOfAChannelMetadataQuery extends QueryParams
{
    public string $key;

    public string $keys;
}
