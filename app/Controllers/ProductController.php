<?php

namespace App\Controllers;
use App\Models\ProductModel;

class ProductController extends BaseController
{
    public function products()
    {
        $productModel = new ProductModel();

        $limit = 10;

        $page = $this->request->getGet('page') ?? 1;

        $offset = ($page - 1) * $limit;
        $serialNumber = $offset +1;


        $products = $productModel->allProducts(['limit' => $limit,'offset' => $offset]);

        $totalProducts = $productModel->countOfProducts();

        $totalPages = $totalProducts / $limit;

        if($totalProducts % $limit != 0){
            $totalPages = (int)$totalPages + 1;
        }else{
            $totalPages = (int)$totalPages;
        }


        return view('products', ['allProducts' => $products, 'totalPages' => $totalPages,'page' => $page,'serialNumber' => $serialNumber]);
    }

    public function updateDetails(){
        $productModel = new ProductModel();

        $rulesOnUpdate = [

            'product_name' => 'required',
            'price' => 'required|numeric',
            'stocks' => 'required|integer',
            'status' => 'required'
            ];

            if (!$this->validate($rulesOnUpdate)) {

            return redirect()->to(base_url('products'))->with('error', 'Please enter valid product details.');

            }
                $id = esc($this->request->getPost('id'));

                $productDetails = $productModel->existingProduct(['id' => $id]);

                if (!$productDetails) {
                    return redirect()->to(base_url('products'));
        }

        $updateData = [
            'product_name' => htmlspecialchars($this->request->getPost('product_name')),
            'price' => htmlspecialchars($this->request->getPost('price')),
            'stocks' => htmlspecialchars($this->request->getPost('stocks')),
            'status' => htmlspecialchars($this->request->getPost('status'))
        ];

        $productModel->updateProduct(['id' => $id, 'updateData' =>$updateData]);

        return redirect()->to(base_url('products'));
                         
    }

    public function deleteDetails(){
        $productModel = new ProductModel();

        $id = $this->request->getPost('id');

        if (!$id || !is_numeric($id)) {
        return redirect()->to(base_url('products'));
        }

        $productDetails = $productModel->existingProduct(['id' => $id]);

        if (!$productDetails) {
                return redirect()->to(base_url('products'));
        }

        $productModel->deleteProduct(['id' => $id]);

        return redirect()->to(base_url('products'));


    }
}