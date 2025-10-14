<?php
declare(strict_types=1);
namespace App\Controller;

use App\Service\Service;

class Controller {
    private Service $service;

    function __construct(Service $service) {
        $this->service = $service;
    }

    public function index() {
        return 'return index';
    }

    public function test() {
        $this->service->test();
    }
}