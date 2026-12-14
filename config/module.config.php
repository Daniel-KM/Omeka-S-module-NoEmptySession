<?php declare(strict_types=1);

namespace NoEmptySession;

return [
    'service_manager' => [
        'factories' => [
            Session\SaveHandler\Db::class => Service\Session\SaveHandlerDbFactory::class,
        ],
    ],
    // A save handler set in the local config takes precedence.
    'session' => [
        'save_handler' => Session\SaveHandler\Db::class,
    ],
];
