<?php

namespace MauticPlugin\MauticOctapusBundle;

/**
 * Events available for Octapus/Yoboto OMNI SMS/Viber plugin.
 */
final class OctapusEvents
{
    public const TOKEN_REPLACEMENT = 'octapus.sms_token_replacement';
    public const SMS_ON_SEND = 'octapus.sms_on_send';
    public const SMS_PRE_SAVE = 'octapus.sms_pre_save';
    public const SMS_POST_SAVE = 'octapus.sms_post_save';
    public const SMS_PRE_DELETE = 'octapus.sms_pre_delete';
    public const SMS_POST_DELETE = 'octapus.sms_post_delete';
    public const ON_CAMPAIGN_TRIGGER_ACTION = 'octapus.sms.on_campaign_trigger_action';
    public const ON_REPLY = 'octapus.sms.on_reply';
    public const ON_CAMPAIGN_REPLY = 'octapus.sms.on_campaign_reply';
    public const ON_SMS_TOKENS_BUILD = 'octapus.sms.on_tokens_build';
}
