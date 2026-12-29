<?php

namespace App\Controllers;
use App\Models\ProductModel;

class ProductController extends BaseController
{
    public function products()
    {
        $productModel = new ProductModel();

        $limit = 5;

        $page = $this->request->getGet('page') ?? 1;

        $offset = ($page - 1) * $limit;
        $serialNumber = $offset +1;


        $products = $productModel->allProducts($limit, $offset);

        $totalProducts = $productModel->countOfProducts();

        $totalPages = $totalProducts / $limit;

        if($totalProducts % $limit != 0){
            $totalPages = (int)$totalPages + 1;
        }else{
            $totalPages = (int)$totalPages;
        }


        return view('products', ['allProducts' => $products, 'totalPages' => $totalPages,'page' => $page,'serialNumber' => $serialNumber]);
    }
}