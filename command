<?php
declare(strict_types=1);
require_once __DIR__.'/Autoload.php';
require_once __DIR__.'/Injector.php';

use App\Database\Database;
use Dotenv\Dotenv;

$dotenv = Dotenv::createImmutable(__DIR__);
$dotenv->load();

use App\Database\Migration\MigrationFactory;


$command = $argv[1] ?? null;

switch ($command) {
    case 'migrate':
        $migrationFactory = make(MigrationFactory::class);
        $migrationFactory->up();
        break;
    case 'migrate:drop':
        $migrationFactory = make(MigrationFactory::class);
        $migrationFactory->down();
        break;
    default:
        // echo "Unknown command: {$command}";
        return;
}