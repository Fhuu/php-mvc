<?php
declare(strict_types=1);
namespace App\Service;


class Service {
    function __construct() {
        echo 'constructing class'.PHP_EOL;
    }

    public function test() {
        echo 'test service';
    }
}