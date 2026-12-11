<?php

declare(strict_types=1);

namespace SendbirdSDK\Enums\MessageType;

/**
 * Specifies the type of message to send. MESG for text message, FILE for file message.
 *
 * Used by:
 * - SendABotMessageRequest.Message_type
 */
enum BotMessageRequestEnum: string
{
    case FILE = 'FILE';
    case MESG = 'MESG';
}
