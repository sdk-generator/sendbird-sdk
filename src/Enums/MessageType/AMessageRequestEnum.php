<?php

declare(strict_types=1);

namespace SendbirdSDK\Enums\MessageType;

/**
 * Used by:
 * - sendAMessage_request.Message_type
 * - updateAMessage_request.Message_type
 * - V3.ByChannelType.ByChannelUrl.Messages.Get.Query.Message_type
 */
enum AMessageRequestEnum: string
{
    case ADMM = 'ADMM';
    case FILE = 'FILE';
    case MESG = 'MESG';
}
