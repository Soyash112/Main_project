<?php

namespace App\Controllers;
use App\Models\ProductModel;

class ProductController extends BaseController
{
    public function products()
    {
        $productModel = new ProductModel();
        $products = $productModel->allProducts();


        return view('products', ['allProducts' => $products]);
    }
}