<?php
declare(strict_types=1);
namespace App\Controller;

use App\Service\Service;

class Controller {
    private Service $service;

    function __construct(Service $service) {
        $this->service = $service;
    }

    public function test() {
        $this->service->test();
    }

    final protected function render(string $file, ?array $data = null) {
        $path =  __DIR__.'/../View/'.$file.'.php';

        if(!file_exists($path)) {
            http_response_code(500);
            echo "View not found: {$file}";
            return;
        }

        if($data) extract($data);
        require $path;
        return $this;
    }
    
    final protected function httpcode(int $code) {
        http_response_code($code);
        return $this;
    }
}