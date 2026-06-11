<?php

// Load App Configuration
require_once dirname(__DIR__) . '/app/config/config.php';

// Load Core MVC Framework files
require_once dirname(__DIR__) . '/app/core/App.php';
require_once dirname(__DIR__) . '/app/core/Controller.php';
require_once dirname(__DIR__) . '/app/core/Database.php';
require_once dirname(__DIR__) . '/app/core/Helper.php';

// Initialize the routing engine
$app = new App();
