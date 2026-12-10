<?php
class OrderController
{
    public function store(): void
    {
        requirePost();
        $name = trim($_POST['customer_name'] ?? '');

        if (!Cart::items()) {
            flash('warning', 'Giỏ hàng đang trống.');
            redirect('cart', 'index');
        }
        if ($name === '' || mb_strlen($name) > 100) {
            flash('danger', 'Vui lòng nhập tên khách hàng (tối đa 100 ký tự).');
            redirect('cart', 'index');
        }

        $total = Cart::total();
        try {
            $orderId = Order::create($name, $total, Cart::items());
        } catch (PDOException $e) {
            // Không để lộ chi tiết lỗi CSDL ra giao diện
            error_log($e->getMessage());
            flash('danger', 'Không thể đặt hàng, vui lòng thử lại.');
            redirect('cart', 'index');
        } catch (RuntimeException $e) {
            flash('danger', $e->getMessage());
            redirect('cart', 'index');
        }

        Cart::clear();
        $_SESSION['last_order'] = ['id' => $orderId, 'name' => $name, 'total' => $total];
        redirect('order', 'success');
    }

    public function success(): void
    {
        if (empty($_SESSION['last_order'])) {
            redirect('product', 'index');
        }
        view('order/success', ['order' => $_SESSION['last_order']]);
    }
}
