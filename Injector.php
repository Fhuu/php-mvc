<?php

declare(strict_types=1);

static $singletons = [];

function make(string $class): ?Object {
    global $singletons;
    $reflector = new ReflectionClass($class);

    if(!$reflector->isInstantiable()) {
        throw new Exception('Tried to instantiate non-instantiable class');
    }

    if($reflector->implementsInterface(ISingleton::class)) {
        // echo 'singleton make'.PHP_EOL;
        // echo 'Loaded and injected class '. $reflector->getName().PHP_EOL;
        if(isset($singletons[$class])) return $singletons[$class];
        
        $singletons[$class] = $reflector->newInstance();
        return $singletons[$class];
    }

    $constructor = $reflector->getConstructor();
    if(!$constructor) return $reflector->newInstance();

    $parameters = $reflector->getConstructor()->getParameters();
    if(sizeof($parameters) == 0) return $reflector->newInstance();

    $dependencies = [];

    foreach($parameters as $parameter) {
        // echo $class.' depends on: '.$parameter->getType().PHP_EOL;
        array_push($dependencies, make($parameter->getType()->__toString()));
    }
    
    // echo 'Loaded and injected class '. $reflector->getName().PHP_EOL;
    return $reflector->newInstanceArgs($dependencies);
}