<?php
class ProductController
{
    public function index(): void
    {
        view('products/index', ['products' => Product::all()]);
    }
}
