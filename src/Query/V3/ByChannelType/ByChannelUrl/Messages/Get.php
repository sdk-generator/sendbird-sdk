<?php
declare(strict_types=1);

namespace SendbirdSDK\Query\V3\ByChannelType\ByChannelUrl\Messages;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Request\QueryParams;
use \SendbirdSDK\Enums\SendAMessageRequestMessageType;
use \SendbirdSDK\Enums\V3\ByChannelType\ByChannelUrl\Messages\Get\{QueryIncludeReplyType, QueryOperatorFilter};

final class Get extends QueryParams
{
    public string $custom_types;

    public bool $include;

    public bool $include_parent_message_info;

    public bool $include_poll_details;

    public bool $include_reactions;

    public QueryIncludeReplyType $include_reply_type;

    public bool $include_thread_info;

    public bool $including_removed;

    #[Required]
    public int $message_id;

    #[Required]
    public int $message_ts;

    public SendAMessageRequestMessageType $message_type;

    public int $next_limit;

    public QueryOperatorFilter $operator_filter;

    public int $prev_limit;

    public bool $reverse;

    public string $sender_id;

    public string $sender_ids;

    public bool $show_subchannel_messages_only;

    public string $user_id;

    public bool $with_sorted_meta_array;
}
