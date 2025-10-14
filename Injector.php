<?php

declare(strict_types=1);

$instances = [];

function make(string $class): ?Object {
    $reflector = new ReflectionClass($class);
    echo 'Loaded and injected class '. $reflector->getName().PHP_EOL;

    if(!$reflector->isInstantiable()) {
        throw new Exception('Tried to instantiate non-instantiable class');
    }

    $constructor = $reflector->getConstructor();
    if(!$constructor) return $reflector->newInstance();

    $parameters = $reflector->getConstructor()->getParameters();
    if(sizeof($parameters) == 0) return $reflector->newInstance();

    $dependencies = [];

    foreach($parameters as $parameter) {
        echo $class.' depends on: '.$parameter->getType().PHP_EOL;
        array_push($dependencies, make($parameter->getType()->__toString()));
    }

    return $reflector->newInstanceArgs($dependencies);
}