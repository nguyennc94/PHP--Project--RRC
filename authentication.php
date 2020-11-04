<?php

  define('ADMIN_LOGIN','project');

define('ADMIN_PASSWORD','project');


if (!isset($_SERVER['PHP_AUTH_USER']) || !isset($_SERVER['PHP_AUTH_PW'])

    || ($_SERVER['PHP_AUTH_USER'] != ADMIN_LOGIN)

    || ($_SERVER['PHP_AUTH_PW'] != ADMIN_PASSWORD)) {

  header('HTTP/1.1 401 Unauthorized');

  header('WWW-Authenticate: Basic realm="Our Project"');

  exit("Access Denied: Username and password required.");

}

 

?>