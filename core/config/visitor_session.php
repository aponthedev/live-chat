<?php

return [

    // Session key for visitor
    'session_key' => 'visitor_id',

    // Lifetime in minutes (true lifetime = huge number)
    'lifetime' => 525600, // 1 year

    // Expire on browser close
    'expire_on_close' => false,

    // Whether to regenerate session when visitor created
    'regenerate' => true,

    'same_site' => 'none',
];
