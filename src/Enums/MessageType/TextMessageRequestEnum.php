<?php

declare(strict_types=1);

namespace SendbirdSDK\Enums\MessageType;

/**
 * Used by:
 * - MigrateMessagesTextMessageRequest.Message_type
 * - sendTextMessageRequestBody.Message_type
 */
enum TextMessageRequestEnum: string
{
    case MESG = 'MESG';
}
