# Sendbird SDK for PHP: operations

[All 92 operations](#operation-index) are available under `SendbirdSDK\Api`. Each link opens the generated method, including the argument types and return type. See the [quick start](../README.md#quick-start) to configure a connector.

## DTO imports

Named DTOs follow the schema hierarchy. Inline DTOs follow the route and HTTP verb. See [`SendbirdUser`](../src/DTOs/SendbirdUser.php) in this SDK.

```php
use \SendbirdSDK\DTOs\SendbirdUser;
```

## Enum example

For [`SendbirdGroupChannel`](../src/DTOs/SendbirdGroupChannel.php), check that `my_role` is set before comparing it with [`SendbirdGroupChannelMyRole`](../src/Enums/SendbirdGroupChannelMyRole.php). This example uses the wire value `operator`.

```php
use \SendbirdSDK\Enums\SendbirdGroupChannelMyRole;

$matches = isset($record->my_role) && $record->my_role === SendbirdGroupChannelMyRole::Operator;
```

## Operation index

| Operation | HTTP | Path | Method under `SendbirdSDK\Api` |
| --- | --- | --- | --- |
| Schedule an announcement | POST | `/v3/announcements` | [`V3\AnnouncementsApi::post()`](../src/Api/V3/AnnouncementsApi.php#L15) |
| View number of daily active users | GET | `/v3/applications/dau` | [`V3\Applications\DauApi::get()`](../src/Api/V3/Applications/DauApi.php#L16) |
| View number of monthly active users | GET | `/v3/applications/mau` | [`V3\Applications\MauApi::get()`](../src/Api/V3/Applications/MauApi.php#L16) |
| List bots | GET | `/v3/bots` | [`V3\BotsApi::get()`](../src/Api/V3/BotsApi.php#L22) |
| Create a bot | POST | `/v3/bots` | [`V3\BotsApi::post()`](../src/Api/V3/BotsApi.php#L38) |
| Delete a bot | DELETE | `/v3/bots/{bot_userid}` | [`V3\BotsApi::deleteByBotUserid()`](../src/Api/V3/BotsApi.php#L55) |
| View a bot | GET | `/v3/bots/{bot_userid}` | [`V3\BotsApi::getByBotUserid()`](../src/Api/V3/BotsApi.php#L71) |
| Update a bot | PUT | `/v3/bots/{bot_userid}` | [`V3\BotsApi::putByBotUserid()`](../src/Api/V3/BotsApi.php#L87) |
| Leave channels - When leaving all channels | DELETE | `/v3/bots/{bot_userid}/channels` | [`V3\Bots\ByBotUserid\ChannelsApi::deleteByBotUserid()`](../src/Api/V3/Bots/ByBotUserid/ChannelsApi.php#L19) |
| Join channels | POST | `/v3/bots/{bot_userid}/channels` | [`V3\Bots\ByBotUserid\ChannelsApi::postByBotUserid()`](../src/Api/V3/Bots/ByBotUserid/ChannelsApi.php#L35) |
| Leave channels - When leaving a specific channel | DELETE | `/v3/bots/{bot_userid}/channels/{channel_url}` | [`V3\Bots\ByBotUserid\ChannelsApi::deleteByBotUseridAndChannelUrl()`](../src/Api/V3/Bots/ByBotUserid/ChannelsApi.php#L54) |
| Send a bot's message | POST | `/v3/bots/{bot_userid}/send` | [`V3\Bots\ByBotUserid\SendApi::postByBotUserid()`](../src/Api/V3/Bots/ByBotUserid/SendApi.php#L16) |
| List channels | GET | `/v3/group_channels` | [`V3\GroupChannelsApi::get()`](../src/Api/V3/GroupChannelsApi.php#L23) |
| Create a group channel | POST | `/v3/group_channels` | [`V3\GroupChannelsApi::post()`](../src/Api/V3/GroupChannelsApi.php#L39) |
| Delete a group channel | DELETE | `/v3/group_channels/{channel_url}` | [`V3\GroupChannelsApi::deleteByChannelUrl()`](../src/Api/V3/GroupChannelsApi.php#L56) |
| Get a group channel | GET | `/v3/group_channels/{channel_url}` | [`V3\GroupChannelsApi::getByChannelUrl()`](../src/Api/V3/GroupChannelsApi.php#L72) |
| Update a group channel | PUT | `/v3/group_channels/{channel_url}` | [`V3\GroupChannelsApi::putByChannelUrl()`](../src/Api/V3/GroupChannelsApi.php#L90) |
| Accept an invitation | PUT | `/v3/group_channels/{channel_url}/accept` | [`V3\GroupChannels\ByChannelUrl\AcceptApi::putByChannelUrl()`](../src/Api/V3/GroupChannels/ByChannelUrl/AcceptApi.php#L16) |
| Freeze a group channel | PUT | `/v3/group_channels/{channel_url}/freeze` | [`V3\GroupChannels\ByChannelUrl\FreezeApi::putByChannelUrl()`](../src/Api/V3/GroupChannels/ByChannelUrl/FreezeApi.php#L16) |
| Unhide a channel | DELETE | `/v3/group_channels/{channel_url}/hide` | [`V3\GroupChannels\ByChannelUrl\HideApi::deleteByChannelUrl()`](../src/Api/V3/GroupChannels/ByChannelUrl/HideApi.php#L18) |
| Hide a channel | PUT | `/v3/group_channels/{channel_url}/hide` | [`V3\GroupChannels\ByChannelUrl\HideApi::putByChannelUrl()`](../src/Api/V3/GroupChannels/ByChannelUrl/HideApi.php#L36) |
| Invite as members | POST | `/v3/group_channels/{channel_url}/invite` | [`V3\GroupChannels\ByChannelUrl\InviteApi::postByChannelUrl()`](../src/Api/V3/GroupChannels/ByChannelUrl/InviteApi.php#L16) |
| Join a channel | PUT | `/v3/group_channels/{channel_url}/join` | [`V3\GroupChannels\ByChannelUrl\JoinApi::putByChannelUrl()`](../src/Api/V3/GroupChannels/ByChannelUrl/JoinApi.php#L16) |
| Leave a channel | PUT | `/v3/group_channels/{channel_url}/leave` | [`V3\GroupChannels\ByChannelUrl\LeaveApi::putByChannelUrl()`](../src/Api/V3/GroupChannels/ByChannelUrl/LeaveApi.php#L17) |
| List members | GET | `/v3/group_channels/{channel_url}/members` | [`V3\GroupChannels\ByChannelUrl\MembersApi::getByChannelUrl()`](../src/Api/V3/GroupChannels/ByChannelUrl/MembersApi.php#L19) |
| Check if member | GET | `/v3/group_channels/{channel_url}/members/{user_id}` | [`V3\GroupChannels\ByChannelUrl\MembersApi::getByChannelUrlAndUserId()`](../src/Api/V3/GroupChannels/ByChannelUrl/MembersApi.php#L37) |
| Mark all messages as read | PUT | `/v3/group_channels/{channel_url}/messages/mark_as_read` | [`V3\GroupChannels\ByChannelUrl\Messages\MarkAsReadApi::putByChannelUrl()`](../src/Api/V3/GroupChannels/ByChannelUrl/Messages/MarkAsReadApi.php#L17) |
| Cancel the registration of operators | DELETE | `/v3/group_channels/{channel_url}/operators` | [`V3\GroupChannels\ByChannelUrl\OperatorsApi::deleteByChannelUrl()`](../src/Api/V3/GroupChannels/ByChannelUrl/OperatorsApi.php#L18) |
| List operators | GET | `/v3/group_channels/{channel_url}/operators` | [`V3\GroupChannels\ByChannelUrl\OperatorsApi::getByChannelUrl()`](../src/Api/V3/GroupChannels/ByChannelUrl/OperatorsApi.php#L36) |
| Register operators to a group channel | POST | `/v3/group_channels/{channel_url}/operators` | [`V3\GroupChannels\ByChannelUrl\OperatorsApi::postByChannelUrl()`](../src/Api/V3/GroupChannels/ByChannelUrl/OperatorsApi.php#L54) |
| Reset chat history | PUT | `/v3/group_channels/{channel_url}/reset_user_history` | [`V3\GroupChannels\ByChannelUrl\ResetUserHistoryApi::putByChannelUrl()`](../src/Api/V3/GroupChannels/ByChannelUrl/ResetUserHistoryApi.php#L16) |
| Stop typing indicators | DELETE | `/v3/group_channels/{channel_url}/typing` | [`V3\GroupChannels\ByChannelUrl\TypingApi::deleteByChannelUrl()`](../src/Api/V3/GroupChannels/ByChannelUrl/TypingApi.php#L17) |
| Start typing indicators | POST | `/v3/group_channels/{channel_url}/typing` | [`V3\GroupChannels\ByChannelUrl\TypingApi::postByChannelUrl()`](../src/Api/V3/GroupChannels/ByChannelUrl/TypingApi.php#L36) |
| Migrate messages | POST | `/v3/migration/{target_channel_url}` | [`V3\MigrationApi::postByTargetChannelUrl()`](../src/Api/V3/MigrationApi.php#L17) |
| List open channels | GET | `/v3/open_channels` | [`V3\OpenChannelsApi::get()`](../src/Api/V3/OpenChannelsApi.php#L22) |
| Create an open channel | POST | `/v3/open_channels` | [`V3\OpenChannelsApi::post()`](../src/Api/V3/OpenChannelsApi.php#L38) |
| Delete an open channel | DELETE | `/v3/open_channels/{channel_url}` | [`V3\OpenChannelsApi::deleteByChannelUrl()`](../src/Api/V3/OpenChannelsApi.php#L55) |
| Get an open channel | GET | `/v3/open_channels/{channel_url}` | [`V3\OpenChannelsApi::getByChannelUrl()`](../src/Api/V3/OpenChannelsApi.php#L71) |
| Update an open channel | PUT | `/v3/open_channels/{channel_url}` | [`V3\OpenChannelsApi::putByChannelUrl()`](../src/Api/V3/OpenChannelsApi.php#L89) |
| Freeze an open channel | PUT | `/v3/open_channels/{channel_url}/freeze` | [`V3\OpenChannels\ByChannelUrl\FreezeApi::putByChannelUrl()`](../src/Api/V3/OpenChannels/ByChannelUrl/FreezeApi.php#L16) |
| Unregister operators from an open channel | DELETE | `/v3/open_channels/{channel_url}/operators` | [`V3\OpenChannels\ByChannelUrl\OperatorsApi::deleteByChannelUrl()`](../src/Api/V3/OpenChannels/ByChannelUrl/OperatorsApi.php#L18) |
| List operators of an open channel | GET | `/v3/open_channels/{channel_url}/operators` | [`V3\OpenChannels\ByChannelUrl\OperatorsApi::getByChannelUrl()`](../src/Api/V3/OpenChannels/ByChannelUrl/OperatorsApi.php#L36) |
| Register operators to an open channel | POST | `/v3/open_channels/{channel_url}/operators` | [`V3\OpenChannels\ByChannelUrl\OperatorsApi::postByChannelUrl()`](../src/Api/V3/OpenChannels/ByChannelUrl/OperatorsApi.php#L54) |
| Remove a registration or device token from an owner | DELETE | `/v3/push/device_tokens/{token_type}/{token}` | [`V3\Push\DeviceTokens\ByTokenTypeApi::deleteByTokenTypeAndToken()`](../src/Api/V3/Push/DeviceTokens/ByTokenTypeApi.php#L18) |
| View who owns a registration or device token | GET | `/v3/push/device_tokens/{token_type}/{token}` | [`V3\Push\DeviceTokens\ByTokenTypeApi::getByTokenTypeAndToken()`](../src/Api/V3/Push/DeviceTokens/ByTokenTypeApi.php#L34) |
| List users | GET | `/v3/users` | [`V3\UsersApi::get()`](../src/Api/V3/UsersApi.php#L20) |
| Create a user | POST | `/v3/users` | [`V3\UsersApi::post()`](../src/Api/V3/UsersApi.php#L36) |
| Delete a user | DELETE | `/v3/users/{user_id}` | [`V3\UsersApi::deleteByUserId()`](../src/Api/V3/UsersApi.php#L53) |
| View a user | GET | `/v3/users/{user_id}` | [`V3\UsersApi::getByUserId()`](../src/Api/V3/UsersApi.php#L69) |
| Update a user | PUT | `/v3/users/{user_id}` | [`V3\UsersApi::putByUserId()`](../src/Api/V3/UsersApi.php#L87) |
| List blocked users | GET | `/v3/users/{user_id}/block` | [`V3\Users\ByUserId\BlockApi::getByUserId()`](../src/Api/V3/Users/ByUserId/BlockApi.php#L20) |
| Block a user | POST | `/v3/users/{user_id}/block` | [`V3\Users\ByUserId\BlockApi::postByUserId()`](../src/Api/V3/Users/ByUserId/BlockApi.php#L38) |
| Unblock a user | DELETE | `/v3/users/{user_id}/block/{target_id}` | [`V3\Users\ByUserId\BlockApi::deleteByUserIdAndTargetId()`](../src/Api/V3/Users/ByUserId/BlockApi.php#L57) |
| Get channel invitation preference | GET | `/v3/users/{user_id}/channel_invitation_preference` | [`V3\Users\ByUserId\ChannelInvitationPreferenceApi::getByUserId()`](../src/Api/V3/Users/ByUserId/ChannelInvitationPreferenceApi.php#L19) |
| Update channel invitation preference | PUT | `/v3/users/{user_id}/channel_invitation_preference` | [`V3\Users\ByUserId\ChannelInvitationPreferenceApi::putByUserId()`](../src/Api/V3/Users/ByUserId/ChannelInvitationPreferenceApi.php#L35) |
| View count preference of a channel | GET | `/v3/users/{user_id}/count_preference/{channel_url}` | [`V3\Users\ByUserId\CountPreferenceApi::getByUserIdAndChannelUrl()`](../src/Api/V3/Users/ByUserId/CountPreferenceApi.php#L19) |
| Update count preference of a channel | PUT | `/v3/users/{user_id}/count_preference/{channel_url}` | [`V3\Users\ByUserId\CountPreferenceApi::putByUserIdAndChannelUrl()`](../src/Api/V3/Users/ByUserId/CountPreferenceApi.php#L35) |
| Mark all messages as read | PUT | `/v3/users/{user_id}/mark_as_read_all` | [`V3\Users\ByUserId\MarkAsReadAllApi::putByUserId()`](../src/Api/V3/Users/ByUserId/MarkAsReadAllApi.php#L17) |
| Delete user metadata | DELETE | `/v3/users/{user_id}/metadata` | [`V3\Users\ByUserId\MetadataApi::deleteByUserId()`](../src/Api/V3/Users/ByUserId/MetadataApi.php#L19) |
| Create user metadata | POST | `/v3/users/{user_id}/metadata` | [`V3\Users\ByUserId\MetadataApi::postByUserId()`](../src/Api/V3/Users/ByUserId/MetadataApi.php#L35) |
| Update user metadata | PUT | `/v3/users/{user_id}/metadata` | [`V3\Users\ByUserId\MetadataApi::putByUserId()`](../src/Api/V3/Users/ByUserId/MetadataApi.php#L54) |
| Delete user metadata | DELETE | `/v3/users/{user_id}/metadata/{key}` | [`V3\Users\ByUserId\MetadataApi::deleteByUserIdAndKey()`](../src/Api/V3/Users/ByUserId/MetadataApi.php#L73) |
| Get specific user metadata | GET | `/v3/users/{user_id}/metadata/{key}` | [`V3\Users\ByUserId\MetadataApi::getByUserIdAndKey()`](../src/Api/V3/Users/ByUserId/MetadataApi.php#L89) |
| Update specific user metadata | PUT | `/v3/users/{user_id}/metadata/{key}` | [`V3\Users\ByUserId\MetadataApi::putByUserIdAndKey()`](../src/Api/V3/Users/ByUserId/MetadataApi.php#L105) |
| List my group channels | GET | `/v3/users/{user_id}/my_group_channels` | [`V3\Users\ByUserId\MyGroupChannelsApi::getByUserId()`](../src/Api/V3/Users/ByUserId/MyGroupChannelsApi.php#L17) |
| Leave my group channels | PUT | `/v3/users/{user_id}/my_group_channels/leave` | [`V3\Users\ByUserId\MyGroupChannels\LeaveApi::putByUserId()`](../src/Api/V3/Users/ByUserId/MyGroupChannels/LeaveApi.php#L17) |
| Remove a registration or device token - When unregistering all device tokens | DELETE | `/v3/users/{user_id}/push` | [`V3\Users\ByUserId\PushApi::deleteByUserId()`](../src/Api/V3/Users/ByUserId/PushApi.php#L21) |
| Choose a push notification content template | PUT | `/v3/users/{user_id}/push/template` | [`V3\Users\ByUserId\Push\TemplateApi::putByUserId()`](../src/Api/V3/Users/ByUserId/Push/TemplateApi.php#L16) |
| List registration or device tokens | GET | `/v3/users/{user_id}/push/{token_type}` | [`V3\Users\ByUserId\PushApi::getByUserIdAndTokenType()`](../src/Api/V3/Users/ByUserId/PushApi.php#L37) |
| Add a registration or device token | POST | `/v3/users/{user_id}/push/{token_type}` | [`V3\Users\ByUserId\PushApi::postByUserIdAndTokenType()`](../src/Api/V3/Users/ByUserId/PushApi.php#L53) |
| Remove a registration or device token - When unregistering a specific token | DELETE | `/v3/users/{user_id}/push/{token_type}/{token}` | [`V3\Users\ByUserId\Push\ByTokenTypeApi::deleteByUserIdAndTokenTypeAndToken()`](../src/Api/V3/Users/ByUserId/Push/ByTokenTypeApi.php#L16) |
| Reset push preferences | DELETE | `/v3/users/{user_id}/push_preference` | [`V3\Users\ByUserId\PushPreferenceApi::deleteByUserId()`](../src/Api/V3/Users/ByUserId/PushPreferenceApi.php#L22) |
| View push preferences | GET | `/v3/users/{user_id}/push_preference` | [`V3\Users\ByUserId\PushPreferenceApi::getByUserId()`](../src/Api/V3/Users/ByUserId/PushPreferenceApi.php#L38) |
| Update push preferences | PUT | `/v3/users/{user_id}/push_preference` | [`V3\Users\ByUserId\PushPreferenceApi::putByUserId()`](../src/Api/V3/Users/ByUserId/PushPreferenceApi.php#L54) |
| View push preferences for a channel | GET | `/v3/users/{user_id}/push_preference/{channel_url}` | [`V3\Users\ByUserId\PushPreferenceApi::getByUserIdAndChannelUrl()`](../src/Api/V3/Users/ByUserId/PushPreferenceApi.php#L73) |
| Update push preferences for a channel | PUT | `/v3/users/{user_id}/push_preference/{channel_url}` | [`V3\Users\ByUserId\PushPreferenceApi::putByUserIdAndChannelUrl()`](../src/Api/V3/Users/ByUserId/PushPreferenceApi.php#L89) |
| Create user token | POST | `/v3/users/{user_id}/token` | [`V3\Users\ByUserId\TokenApi::postByUserId()`](../src/Api/V3/Users/ByUserId/TokenApi.php#L16) |
| View number of channels with unread messages | GET | `/v3/users/{user_id}/unread_channel_count` | [`V3\Users\ByUserId\UnreadChannelCountApi::getByUserId()`](../src/Api/V3/Users/ByUserId/UnreadChannelCountApi.php#L17) |
| View number of unread messages | GET | `/v3/users/{user_id}/unread_message_count` | [`V3\Users\ByUserId\UnreadMessageCountApi::getByUserId()`](../src/Api/V3/Users/ByUserId/UnreadMessageCountApi.php#L17) |
| List messages | GET | `/v3/{channel_type}/{channel_url}/messages` | [`V3\ByChannelType\ByChannelUrl\MessagesApi::getByChannelTypeAndChannelUrl()`](../src/Api/V3/ByChannelType/ByChannelUrl/MessagesApi.php#L23) |
| Send a message | POST | `/v3/{channel_type}/{channel_url}/messages` | [`V3\ByChannelType\ByChannelUrl\MessagesApi::postByChannelTypeAndChannelUrl()`](../src/Api/V3/ByChannelType/ByChannelUrl/MessagesApi.php#L41) |
| Get total number of messages in a channel | GET | `/v3/{channel_type}/{channel_url}/messages/total_count` | [`V3\ByChannelType\ByChannelUrl\Messages\TotalCountApi::getByChannelTypeAndChannelUrl()`](../src/Api/V3/ByChannelType/ByChannelUrl/Messages/TotalCountApi.php#L16) |
| Delete a message | DELETE | `/v3/{channel_type}/{channel_url}/messages/{message_id}` | [`V3\ByChannelType\ByChannelUrl\MessagesApi::deleteByChannelTypeAndChannelUrlAndMessageId()`](../src/Api/V3/ByChannelType/ByChannelUrl/MessagesApi.php#L60) |
| Get a message | GET | `/v3/{channel_type}/{channel_url}/messages/{message_id}` | [`V3\ByChannelType\ByChannelUrl\MessagesApi::getByChannelTypeAndChannelUrlAndMessageId()`](../src/Api/V3/ByChannelType/ByChannelUrl/MessagesApi.php#L76) |
| Update a message | PUT | `/v3/{channel_type}/{channel_url}/messages/{message_id}` | [`V3\ByChannelType\ByChannelUrl\MessagesApi::putByChannelTypeAndChannelUrlAndMessageId()`](../src/Api/V3/ByChannelType/ByChannelUrl/MessagesApi.php#L94) |
| Remove extra data from a message | DELETE | `/v3/{channel_type}/{channel_url}/messages/{message_id}/sorted_metaarray` | [`V3\ByChannelType\ByChannelUrl\Messages\ByMessageId\SortedMetaarrayApi::deleteByChannelTypeAndChannelUrlAndMessageId()`](../src/Api/V3/ByChannelType/ByChannelUrl/Messages/ByMessageId/SortedMetaarrayApi.php#L23) |
| Add extra data to a message | POST | `/v3/{channel_type}/{channel_url}/messages/{message_id}/sorted_metaarray` | [`V3\ByChannelType\ByChannelUrl\Messages\ByMessageId\SortedMetaarrayApi::postByChannelTypeAndChannelUrlAndMessageId()`](../src/Api/V3/ByChannelType/ByChannelUrl/Messages/ByMessageId/SortedMetaarrayApi.php#L41) |
| Update extra data in a message | PUT | `/v3/{channel_type}/{channel_url}/messages/{message_id}/sorted_metaarray` | [`V3\ByChannelType\ByChannelUrl\Messages\ByMessageId\SortedMetaarrayApi::putByChannelTypeAndChannelUrlAndMessageId()`](../src/Api/V3/ByChannelType/ByChannelUrl/Messages/ByMessageId/SortedMetaarrayApi.php#L60) |
| Delete a channel metadata - When deleting all items of a channel metadata | DELETE | `/v3/{channel_type}/{channel_url}/metadata` | [`V3\ByChannelType\ByChannelUrl\MetadataApi::deleteByChannelTypeAndChannelUrl()`](../src/Api/V3/ByChannelType/ByChannelUrl/MetadataApi.php#L18) |
| View a channel metadata - When retrieving all items of a channel metadata | GET | `/v3/{channel_type}/{channel_url}/metadata` | [`V3\ByChannelType\ByChannelUrl\MetadataApi::getByChannelTypeAndChannelUrl()`](../src/Api/V3/ByChannelType/ByChannelUrl/MetadataApi.php#L34) |
| Create a channel metadata | POST | `/v3/{channel_type}/{channel_url}/metadata` | [`V3\ByChannelType\ByChannelUrl\MetadataApi::postByChannelTypeAndChannelUrl()`](../src/Api/V3/ByChannelType/ByChannelUrl/MetadataApi.php#L52) |
| Update a channel metadata - When updating existing items of a channel metadata by their ke | PUT | `/v3/{channel_type}/{channel_url}/metadata` | [`V3\ByChannelType\ByChannelUrl\MetadataApi::putByChannelTypeAndChannelUrl()`](../src/Api/V3/ByChannelType/ByChannelUrl/MetadataApi.php#L71) |
