<?php

namespace App\Constants;

class Status
{

    const ENABLE = 1;
    const DISABLE = 0;

    const YES = 1;
    const NO = 0;

    const VERIFIED = 1;
    const UNVERIFIED = 0;

    const PAYMENT_INITIATE = 0;
    const PAYMENT_SUCCESS = 1;
    const PAYMENT_PENDING = 2;
    const PAYMENT_REJECT = 3;

    const TICKET_OPEN = 0;
    const TICKET_ANSWER = 1;
    const TICKET_REPLY = 2;
    const TICKET_CLOSE = 3;

    const PRIORITY_LOW = 1;
    const PRIORITY_MEDIUM = 2;
    const PRIORITY_HIGH = 3;

    const USER_ACTIVE = 1;
    const USER_BAN = 0;

    const GOOGLE_PAY = 5001;

    const CUR_BOTH = 1;
    const CUR_TEXT = 2;
    const CUR_SYM = 3;

    const PUSHER = 1;
    const WEB_SOCKET = 2;
    const REVERB = 3;

    const ORGANIZER = 1;
    const MANAGER = 2;
    const AGENT = 3;

    const MONTHLY = 'monthly';
    const YEARLY = 'yearly';
    const INCOMING_CHAT = 3;

    const ONLINE = 'online';
    const ALL_TIME = 'all_time';

    const CIRCLE = 'circle';
    const BAR = 'bar';
    const IMAGE = 'image';

    const BOTTOM_LEFT = 'bottom_left';
    const BOTTOM_RIGHT = 'bottom_right';
    const BOTTOM_CENTER = 'bottom_center';
    const CENTER_LEFT = 'center_left';
    const CENTER_RIGHT = 'center_right';
    const CENTER = 'center';

}
