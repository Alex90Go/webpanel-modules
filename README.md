webpanel-modules
================

Module set for webpanel-core (2012). A module is a
directory with an index.php; the panel dispatcher
(lib/Panel.php in webpanel-core) includes it for
`?module=<name>`.

Modules
-------
    dashboard/   user count + last 10 logins
    users/       list + create (php-utils validation)

Add a module
------------
    1. mkdir modules/<name>
    2. add index.php (plain PHP, no routing of its own)
    3. it is reachable on the next request
