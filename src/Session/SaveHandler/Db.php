<?php declare(strict_types=1);

namespace NoEmptySession\Session\SaveHandler;

use Omeka\Session\SaveHandler\Db as OmekaDb;

/**
 * Database save handler whose destruction succeeds when no row is stored.
 *
 * A session created without cookie is not saved, so it has no row. On login,
 * session_regenerate_id() destroys the old session, and php closes the session
 * without saving it when the destruction fails, so the identity is lost.
 *
 * The session is locked until it is closed, when the core does not do it, so
 * concurrent requests of a user do not lose data, for example a csrf token.
 */
class Db extends OmekaDb
{
    /**
     * Maximum seconds to wait for the session used by another request.
     */
    const LOCK_TIMEOUT = 10;

    /**
     * @var string|null
     */
    protected $sessionLockName;

    #[\ReturnTypeWillChange]
    public function read($id)
    {
        if (!method_exists(OmekaDb::class, 'lock')) {
            $this->lockSession((string) $id);
        }
        return parent::read($id);
    }

    #[\ReturnTypeWillChange]
    public function close()
    {
        $this->unlockSession();
        return parent::close();
    }

    #[\ReturnTypeWillChange]
    public function destroy($id)
    {
        parent::destroy($id);
        return true;
    }

    protected function lockSession(string $id): void
    {
        $name = 'omeka_session_' . sha1($id);
        if ($this->sessionLockName === $name) {
            return;
        }
        $this->unlockSession();
        try {
            if ($this->conn->fetchOne('SELECT GET_LOCK(?, ?)', [$name, static::LOCK_TIMEOUT])) {
                $this->sessionLockName = $name;
            }
        } catch (\Throwable $e) {
            // The session can be used without lock.
        }
    }

    protected function unlockSession(): void
    {
        if ($this->sessionLockName === null) {
            return;
        }
        try {
            $this->conn->fetchOne('SELECT RELEASE_LOCK(?)', [$this->sessionLockName]);
        } catch (\Throwable $e) {
            // The lock is released with the connection anyway.
        }
        $this->sessionLockName = null;
    }
}
