<?php
declare(strict_types=1);

namespace App\Model;

use App\Database\Database;

class Model {
    private $data = [] ;
    protected ?Database $database = null;
    protected static ?string $table = null;

    public function __construct(Database $database) {
        $this->database = $database;
    }

    public function __get($name) {
        return $this->data[$name];
    }

    public function __set($name, $value) {
        $this->data[$name] = $value;
    }

    public function save() {
        $query = "INSERT into :table";
        foreach($this->data as $key => $value) {
            error_log($key. ' contains '. $value.PHP_EOL);
        }

        error_log($query);
    }
}