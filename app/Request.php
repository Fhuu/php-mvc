<?php

declare(strict_types=1);

namespace App;


class Request {
    public $cookies;
    public $params;
    public $query;

    public function __construct() {
        $cookies = $_COOKIE;
        $query = $_GET;
        $body = $_POST;
    }
}