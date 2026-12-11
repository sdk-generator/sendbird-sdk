<?php

declare(strict_types=1);

namespace SendbirdSDK\Enums;

/**
 * * This property is available when message_type is FILE.
 *
 * Used by:
 * - SendABotMessageRequest.Mention_type
 * - sendAMessage_request.Mention_type
 * - sendAdminMessageRequestBody.Mention_type
 * - sendFileMessageRequestBody.Mention_type
 * - sendTextMessageRequestBody.Mention_type
 */
enum MentionTypeEnum: string
{
    case Channel = 'channel';
    case Users = 'users';
}
