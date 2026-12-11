<?php

declare(strict_types=1);

namespace SendbirdSDK\Enums\MessageType;

/**
 * Used by:
 * - MigrateMessagesAdminMessageRequest.Message_type
 * - sendAdminMessageRequestBody.Message_type
 */
enum AdminMessageRequestEnum: string
{
    case ADMM = 'ADMM';
}
