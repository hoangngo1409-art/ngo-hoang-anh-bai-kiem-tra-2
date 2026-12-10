<?php
class CartController
{
    public function index(): void
    {
        view('cart/index', ['items' => Cart::items(), 'total' => Cart::total()]);
    }

    public function add(): void
    {
        requirePost();
        $product = Product::find((int) ($_POST['id'] ?? 0));
        $qty = (int) ($_POST['quantity'] ?? 1);

        if (!$product || $qty < 1) {
            flash('danger', 'Sản phẩm hoặc số lượng không hợp lệ.');
        } elseif (Cart::add($product, $qty)) {
            flash('success', "Đã thêm \"{$product['name']}\" vào giỏ hàng.");
        } else {
            flash('warning', 'Số lượng trong giỏ vượt quá tồn kho.');
        }
        redirect('product', 'index');
    }

    public function remove(): void
    {
        requirePost();
        Cart::remove((int) ($_POST['id'] ?? 0));
        flash('success', 'Đã xóa sản phẩm khỏi giỏ hàng.');
        redirect('cart', 'index');
    }
}
