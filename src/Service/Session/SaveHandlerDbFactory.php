<?php declare(strict_types=1);

namespace NoEmptySession\Service\Session;

use Laminas\ServiceManager\Factory\FactoryInterface;
use NoEmptySession\Session\SaveHandler\Db;
use Psr\Container\ContainerInterface;

class SaveHandlerDbFactory implements FactoryInterface
{
    public function __invoke(ContainerInterface $services, $requestedName, ?array $options = null)
    {
        return new Db($services->get('Omeka\Connection'));
    }
}
