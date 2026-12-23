<?php
declare(strict_types=1);

namespace SendbirdSDK\Query;

use \SDKRuntime\Request\QueryParams;

final class GetAMessageQuery extends QueryParams
{
    public bool $include_parent_message_info;

    public bool $include_poll_details;

    public bool $include_reactions;

    public bool $include_thread_info;

    public bool $with_sorted_meta_array;
}
