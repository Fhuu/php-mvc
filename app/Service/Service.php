<?php
declare(strict_types=1);
namespace App\Service;

use App\Model\Model;
use App\Model\ProductModel;

class Service {
    private ?Model $model = null;
    private ?ProductModel $product = null;

    function __construct(Model $model, ProductModel $product) {
        $this->model = $model;
        $this->product = $product;
    }

    public function test() {
        $product = make(ProductModel::class);
        $product->field = "hi";
        $product->name = "Test User";
        $product->save();
    }
}