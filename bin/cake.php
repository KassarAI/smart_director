#!/usr/bin/php -q
<?php
// Check platform requirements
require dirname(__DIR__) . '/config/requirements.php';
require dirname(__DIR__) . '/vendor/autoload.php';

// Force local environment specifically for Windows CLI to resolve split-brain db connections
if (!isset($_SERVER['SERVER_NAME']) && strtoupper(substr(PHP_OS, 0, 3)) === 'WIN') {
    $_SERVER['SERVER_NAME'] = 'localhost';
}

use App\Application;
use Cake\Console\CommandRunner;

// Build the runner with an application and root executable name.
$runner = new CommandRunner(new Application(dirname(__DIR__) . '/config'), 'cake');
exit($runner->run($argv));
