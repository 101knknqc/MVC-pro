<?php
define('SITE_URL', str_replace("index.php", "", (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off' ? "https" : 'http') . '://' . $_SERVER["HTTP_HOST"]));
define('SITE_NAME', '');
  define("SITE_PATH", "");
define("DB_HOST", "localhost");
define("DB_USER", "azrurl"); 
define("DB_PASS", ""); 
define("DB_NAME", "");
define("DISCORD", "https://discord.com/invite//");
define("PATH_CONTROLLERS", __DIR__ . "/controllers");
define("PATH_ADMINCONTROLLERS", __DIR__ . "/controllers/admin");
define("PATH_VIEWS", __DIR__ . "/views");
define("PATH_MODELS", __DIR__ . "/models");
define("PANEL_ADMIN", " /dashboard/");
