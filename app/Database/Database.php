<?php
declare(strict_types=1);

namespace App\Database;

use PDO;

class Database {

    public static ?Database $instance = null;
    private ?PDO $pdo = null;

    public function __construct() {
        // echo 'using database: '. $_ENV['POSTGRES_DB']. PHP_EOL;
        try {
            $this->pdo = new PDO(
                'pgsql:host='.$_ENV['POSTGRES_HOST'].';port='.$_ENV['POSTGRES_PORT'].';dbname='.$_ENV['POSTGRES_DB'], 
                $_ENV['POSTGRES_USER'], $_ENV['POSTGRES_PASSWORD'],
                [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
                ]
            );
        } catch(Exception $e) {
            echo 'ERROR resolving database'.PHP_EOL.'ERROR: '.$e.PHP_EOL;
        }
    }

    public static function getInstance() : Database {
        if(!isset(self::$instance)) {
            self::$instance = make(Database::class);
        }

        return self::$instance;
    }


}