<?php declare(strict_types=1);

namespace NoEmptySessionTest\Session;

use Doctrine\DBAL\Connection;
use NoEmptySession\Session\SaveHandler\Db;
use PHPUnit\Framework\TestCase;

class SaveHandlerDbTest extends TestCase
{
    public function testDestroyOfUnsavedSessionSucceeds(): void
    {
        $connection = $this->createMock(Connection::class);
        $connection->expects($this->once())
            ->method('delete')
            ->with('session', ['id' => 'abc'])
            ->willReturn(0);
        $this->assertTrue((new Db($connection))->destroy('abc'));
    }
}
