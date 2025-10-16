<?php
declare(strict_types=1);

namespace App\Database\Migration;

class Schema {
    private array $columns = [];
    private string $table = '';
    public function __construct() {

    }

    final public function build(): string {
        $columnDefinitions = array_map(function($key, $value) {return "{$key}{$value}";}, array_keys($this->columns), $this->columns);
        $query = "CREATE TABLE IF NOT EXISTS {$this->table} (".implode(', ', $columnDefinitions).");";
        return $query;
    }

    public function table(string $table): void {
        $this->table = $table;
    }

    public function integer(string $name, array $options) {
        $this->columns[$name] = " integer".$this->processOptions($options);
    }

    private function processOptions(array $options): string {

        $result = "";
        foreach($options as $option => $value) {
            switch(strtolower($option)) {
                case 'nullable':
                    if(!$value) $result .= " NOT NULL";
                    break;
                case 'default':
                    if($value === null) break;
                    if(is_string($value)) $result .= ' DEFAULT "'.$value.'"';
                    else $result .= ' DEFAULT '.$value;
                    break;
                case 'primary':
                    if($value) $result .= ' PRIMARY KEY';
                    break;
                default:
                    break;
            }
        }

        return $result;
    }
}