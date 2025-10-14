<?php

declare(strict_types=1);
namespace App;

use App\Controller\Controller;

Router::get('/index', function() {
    return 'index from routes';
});

Router::get('/controller', [Controller::class, 'index']);