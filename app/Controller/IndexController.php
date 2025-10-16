<?php

declare(strict_types=1);

namespace App\Controller;

use App\Controller\Controller;

class IndexController extends Controller {
    public function __construct() {

    }

    public function index() {
        return $this->httpcode(500)->render('index/index');
    }
}