<?php
declare(strict_types=1);
namespace App\Database\Migration;

use App\Database\Database;

class MigrationFactory {
    private ?Database $database = null;
    public function __construct(Database $database) {
        $this->database = $database;
    }

    private static $migrationClasses = [
        TestMigration::class,
    ];

    public function up() {
        foreach(self::$migrationClasses as $class) {
            $migrationObject = make($class);
            $migrationObject->up();
            $query = $migrationObject->build();
            $this->database->exec($query);
        }
    }

    public function down() {
        foreach(self::$migrationClasses as $classes) {
            $migrationObject = make($class);
            $migrationObject->down();
            $query = $migrationObject->build();
            $this->database->exec($query);
        }
    }
}