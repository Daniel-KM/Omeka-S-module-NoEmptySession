<?php declare(strict_types=1);

namespace NoEmptySession\Session\SaveHandler;

use Omeka\Session\SaveHandler\Db as OmekaDb;

/**
 * Database save handler whose destruction succeeds when no row is stored.
 *
 * A session created without cookie is not saved, so it has no row. On login,
 * session_regenerate_id() destroys the old session, and php closes the session
 * without saving it when the destruction fails, so the identity is lost.
 */
class Db extends OmekaDb
{
    #[\ReturnTypeWillChange]
    public function destroy($id)
    {
        parent::destroy($id);
        return true;
    }
}
