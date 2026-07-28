<?php
// Load Config
require_once 'config/config.php';

// Load Helpers
require_once 'helpers/session_helper.php';
require_once 'helpers/url_helper.php';

// Autoload Core Libraries (App, Controller, Database)
spl_autoload_register(function($className) {
    $file = __DIR__ . '/core/' . $className . '.php';
    if (file_exists($file)) {
        require_once $file;
    }
});
