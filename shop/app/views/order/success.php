<div class="card shadow-sm mx-auto text-center" style="max-width: 520px">
    <div class="card-body p-4">
        <h1 class="h3 text-success">Đặt hàng thành công!</h1>
        <p class="mb-1">Mã đơn hàng: <strong>#<?= (int) $order['id'] ?></strong></p>
        <p class="mb-1">Khách hàng: <strong><?= e($order['name']) ?></strong></p>
        <p>Tổng tiền: <strong class="text-danger"><?= money($order['total']) ?></strong></p>
        <a href="<?= url('product', 'index') ?>" class="btn btn-primary">Tiếp tục mua hàng</a>
    </div>
</div>
