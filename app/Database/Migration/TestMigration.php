<?php

declare(strict_types=1);

namespace App\Database\Migration;

use App\Database\Migration\Migration;
use App\Database\Migration\Schema;


class TestMigration extends Migration{ 
    public function __construct(Schema $schema) {
        $this->schema = $schema;
        parent::__construct($schema);
    }

    public function up() : void {
        $this->schema->table('table1');
        $this->schema->integer('field1', [
            'nullable' => false,
            'default' => 1
        ]);

        $this->schema->integer('field2', [
            'nullable' => false,
            'default' => 3,
            'primary' => true
        ]);
    }

    // Create down function
    public function down() : void {
        
    }
}