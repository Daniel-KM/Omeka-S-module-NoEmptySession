No Empty Session (module for Omeka S)
=====================================

> __New versions of this module and support for Omeka S version 3.0 and above
> are available on [GitLab], which seems to respect users and privacy better
> than the previous repository.__

[No Empty Session] is a module for [Omeka S] that creates the session and its
cookie only when there is something to store in it, not for each visitor and
each bot, for privacy and performance.

Currently, by default, Omeka starts a session for each request, even for an
anonymous visitor who only reads public pages, because the authentication checks
the session to know if the visitor is logged in. So each visitor receives a
session cookie and each request is saved in the table `session` of the database.
On some well-known sites, it means 100000 to 500000 useless sessions each day.

With this module, a session is created only when needed: login, csrf token of a
form, message to display on the next page, etc. The anonymous visitors who only
browse the site and the allowed bots get no cookie and nothing is written in the
database. Technically, the session is created lately, at the end of the request,
and only if a value was stored.


Installation
------------

See general end user documentation for [installing a module].

* From the zip

Download the last release [NoEmptySession.zip] from the list of releases, and
uncompress it in the `modules` directory.

* From the source and for development

If the module was installed from the source, rename the name of the folder of
the module to `NoEmptySession`.

Then install it like any other Omeka module.


Usage
-----

The module has no settings and it works once enabled.

The config form displays the size of the table of sessions and allows to empty
it to get off to a good start.

Omeka won't create session, but some modules and themes store data in cookie in
all pages and, in that case, this module is useless.

The module replaces the database save handler of the sessions by the same one,
whose destruction succeeds when the session was not saved: on login, the session
is regenerated, and php closes it without saving it when the destruction of the
previous one fails, so the user would not be logged in, for example after the
return from an identity provider (module Single Sign-On). A save handler set in
the file `config/local.config.php` takes precedence.

### Concurrent requests

The module locks the session during the request, like the default sessions of
php, because the database save handler of Omeka does not: when two requests of
the same user run at the same time, for example in two tabs, the last one to end
overwrites the session saved by the other one, so a form may be rejected with
the message "Invalid or missing CSRF token". A request waits at most 10 seconds
for the session, then it goes on without lock.

To avoid to wait, the session is released early on routes that only read it:
files served by module Access, state of jobs of module Log, internal api and
iiif servers (images, media and manifests). Other routes can be added with the
key `[noemptysession][read_only_routes]` in the file `config/local.config.php`.

### For module developers

It is recommended to avoid to store a value when it is useless.

### For theme designers

It is recommended to keep the login page separately or to manage it via ajax to
avoid to force to store the session on each page.


Warning
-------

Use it at your own risk.

It's always recommended to backup your files and your databases and to check
your archives regularly so you can roll back if needed.


Troubleshooting
---------------

See online issues on the [module issues] page on GitLab.


License
-------

This module is published under the [CeCILL v2.1] license, compatible with
[GNU/GPL] and approved by [FSF] and [OSI].

This software is governed by the CeCILL license under French law and abiding by
the rules of distribution of free software. You can use, modify and/ or
redistribute the software under the terms of the CeCILL license as circulated by
CEA, CNRS and INRIA at the following URL "http://www.cecill.info".

As a counterpart to the access to the source code and rights to copy, modify and
redistribute granted by the license, users are provided only with a limited
warranty and the software's author, the holder of the economic rights, and the
successive licensors have only limited liability.

In this respect, the user's attention is drawn to the risks associated with
loading, using, modifying and/or developing or reproducing the software by the
user in light of its specific status of free software, that may mean that it is
complicated to manipulate, and that also therefore means that it is reserved for
developers and experienced professionals having in-depth computer knowledge.
Users are therefore encouraged to load and test the software's suitability as
regards their requirements in conditions enabling the security of their systems
and/or data to be ensured and, more generally, to use and operate it in the same
conditions as regards security.

The fact that you are presently reading this means that you have had knowledge
of the CeCILL license and that you accept its terms.


Copyright
---------

* Copyright Daniel Berthereau, 2026 (see [Daniel-KM] on GitLab)

This module was build for the maintenance of the digital library [Numistral].


[No Empty Session]: https://gitlab.com/Daniel-KM/Omeka-S-module-NoEmptySession
[Omeka S]: https://omeka.org/s
[installing a module]: https://omeka.org/s/docs/user-manual/modules/#installing-modules
[NoEmptySession.zip]: https://gitlab.com/Daniel-KM/Omeka-S-module-NoEmptySession/-/releases
[module issues]: https://gitlab.com/Daniel-KM/Omeka-S-module-NoEmptySession/-/work_items
[CeCILL v2.1]: https://www.cecill.info/licences/Licence_CeCILL_V2.1-en.html
[GNU/GPL]: https://www.gnu.org/licenses/gpl-3.0.html
[FSF]: https://www.fsf.org
[OSI]: http://opensource.org
[GitLab]: https://gitlab.com/Daniel-KM
[Numistral]: https://omeka.numistral.fr
[Daniel-KM]: https://gitlab.com/Daniel-KM "Daniel Berthereau"
