<?php
declare(strict_types=1);

namespace App\Database\Migration;

abstract class Migration {
    protected Schema $schema;

    public function __construct(Schema $schema) {
        $this->schema = $schema;
    }

    final public function build() : string {
        return $this->schema->build();
    }

    public abstract function up() : void;

    public abstract function down() : void;
}