<?php
declare(strict_types=1);

namespace SendbirdSDK\Collections;

use \SDKRuntime\Attributes\Discriminator;
use \SendbirdSDK\DTOs\{
    MigrateMessagesAdminMessageRequest, MigrateMessagesFileMessageRequest, MigrateMessagesTextMessageRequest
};
use \TypedArray\TypedCollection;

final class MigrateMessagesRequestMessages extends TypedCollection
{
    #[Discriminator('message_type')]
    protected MigrateMessagesTextMessageRequest|MigrateMessagesFileMessageRequest|MigrateMessagesAdminMessageRequest $type;
}
