<?php declare(strict_types=1);

namespace NoEmptySession\Mvc;

use Laminas\Http\Request;
use Laminas\Mvc\MvcEvent;
use Laminas\Session\Container;

/**
 * Release the session early on routes that only read it.
 *
 * The session is locked during the request, so the requests of a user wait for
 * each other, for example the tiles of an image viewer. The data remain
 * readable, but the changes are not saved.
 */
class ReadOnlySessionListener
{
    public function onRoute(MvcEvent $event): void
    {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            return;
        }

        $request = $event->getRequest();
        if (!$request instanceof Request || !($request->isGet() || $request->isHead())) {
            return;
        }

        $routeMatch = $event->getRouteMatch();
        if (!$routeMatch) {
            return;
        }

        $config = $event->getApplication()->getServiceManager()->get('Config');
        $routes = $config['noemptysession']['read_only_routes'] ?? [];
        $routeName = (string) $routeMatch->getMatchedRouteName();
        foreach ($routes as $route) {
            if ($routeName === $route || strpos($routeName, $route . '/') === 0) {
                static::release();
                return;
            }
        }
    }

    /**
     * Close the session without saving and keep its data readable.
     */
    public static function release(): void
    {
        $storage = Container::getDefaultManager()->getStorage();
        $data = $storage->toArray(true);
        session_abort();
        $storage->fromArray($data);
        $storage->markImmutable();
    }
}
