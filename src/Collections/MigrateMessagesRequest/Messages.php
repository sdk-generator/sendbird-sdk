<?php
declare(strict_types=1);

namespace SendbirdSDK\Collections\MigrateMessagesRequest;

use \SDKRuntime\Attributes\Discriminator;
use \SendbirdSDK\DTOs\{
    MigrateMessagesAdminMessageRequest, MigrateMessagesFileMessageRequest, MigrateMessagesTextMessageRequest
};
use \TypedArray\TypedCollection;

final class Messages extends TypedCollection
{
    #[Discriminator('message_type')]
    protected MigrateMessagesTextMessageRequest|MigrateMessagesFileMessageRequest|MigrateMessagesAdminMessageRequest $type;
}
