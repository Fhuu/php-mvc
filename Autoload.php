<?php
declare(strict_types=1);

$prefixes = [
    'App' => __DIR__.'/app/',
    'Dotenv' => __DIR__.'/vendor/vlucas/phpdotenv/src/',
    'PhpOption' => __DIR__.'/vendor/phpoption/phpoption/src/PhpOption/',
    'GrahamCampbell\\ResultType' => __DIR__.'/vendor/graham-campbell/result-type/src/',
];

spl_autoload_register(function($class) {
    error_log('Requiring class '. $class.PHP_EOL);
    global $prefixes;

    try {
        $pathname = __DIR__.'/'.str_replace('\\', '/', $class).'.php';
        foreach($prefixes as $prefix => $path) {
            if(str_contains($class, $prefix)) {
                $pathname = $path.str_replace('\\', '/', str_replace($prefix.'\\', '', $class)).'.php';
                break;            
            }
        }

        error_log('requiring '.$pathname.PHP_EOL);
        require_once $pathname;
    } catch(Exception $e) {
        error_log('ERROR resolving class '. $class.PHP_EOL. 'Error: '. $e.PHP_EOL);
    }
});