<?php

declare(strict_types=1);

namespace SendbirdSDK\Enums\MessageType;

/**
 * Used by:
 * - MigrateMessagesFileMessageRequest.Message_type
 * - sendFileMessageRequestBody.Message_type
 */
enum FileMessageRequestEnum: string
{
    case FILE = 'FILE';
}
