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
    'noemptysession' => [
        // Routes that only read the session: it is released once the user is
        // authenticated, so the concurrent requests of the user do not wait.
        // A name matches the route and its child routes. Only get requests.
        'read_only_routes' => [
            'access-file',
            'admin/job-state',
            'api-local/default',
            'iiifserver',
            'imageserver',
            'mediaserver',
        ],
    ],
];
