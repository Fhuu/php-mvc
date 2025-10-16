<?php
declare(strict_types=1);

namespace App\Database;

use PDO;
use ISingleton;

class Database implements ISingleton{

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

    public function exec(string $query) {
        try {
            $this->pdo->exec($query);
        } catch(Exception $e) {
            echo $e->getMessage();
        }
    }

    public function execSQLInjectionSafe(string $query, array $data) {
        try {
            $this->pdo->prepare($query);
            
            foreach($data as $key => $value) {
                $this->pdo->withBinding($key, $value);
            }

            $this->pdo->execute();

        } catch(Exception $e) {
            echo $e->getMessage();
        }
    }

}