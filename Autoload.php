<?php
declare(strict_types=1);

$prefixes = [
    'App' => __DIR__.'/app/',
];

spl_autoload_register(function($class) {
    global $prefixes;

    try {
        $path = explode('\\', $class);
        $pathname;

        if(isset($prefixes[$path[0]]))
            $pathname = $prefixes[$path[0]].str_replace('\\', '/', str_replace($path[0].'\\', '', $class)).'.php';
        else 
            $pathname = __DIR__.'/'.str_replace('\\', '/', $class).'.php';
        
        echo 'requiring '.$pathname.PHP_EOL;
        require_once $pathname;
    } catch(Exception $e) {
        echo $e;
    }
});