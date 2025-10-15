<?php

namespace phpunit;

use PHPUnit\Framework\TestCase;

class ClassTest extends TestCase {
    public function testAdd() {
        $this->assertEquals(2, 1 + 1);
    }

    public function testSubstract() {
        $this->assertEquals(0, 1 - 2);
    }
}