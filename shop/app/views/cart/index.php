<h1 class="h3 mb-3">Giỏ hàng</h1>
<?php if (!$items): ?>
    <div class="alert alert-info">
        Giỏ hàng đang trống. <a href="<?= url('product', 'index') ?>" class="alert-link">Chọn sản phẩm</a>
    </div>
<?php else: ?>
    <div class="table-responsive">
        <table class="table table-bordered table-hover bg-white align-middle">
            <thead class="table-dark">
                <tr>
                    <th>Tên sản phẩm</th>
                    <th class="text-end">Đơn giá</th>
                    <th class="text-center">Số lượng</th>
                    <th class="text-end">Thành tiền</th>
                    <th class="text-center">Thao tác</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($items as $item): ?>
                <tr>
                    <td><?= e($item['name']) ?></td>
                    <td class="text-end"><?= money($item['price']) ?></td>
                    <td class="text-center"><?= (int) $item['quantity'] ?></td>
                    <td class="text-end"><?= money($item['price'] * $item['quantity']) ?></td>
                    <td class="text-center">
                        <form method="post" action="<?= url('cart', 'remove') ?>">
                            <?= csrfField() ?>
                            <input type="hidden" name="id" value="<?= (int) $item['id'] ?>">
                            <button class="btn btn-sm btn-danger">Xóa</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
            <tfoot>
                <tr class="fw-bold">
                    <td colspan="3" class="text-end">Tổng tiền</td>
                    <td class="text-end text-danger"><?= money($total) ?></td>
                    <td></td>
                </tr>
            </tfoot>
        </table>
    </div>

    <div class="card shadow-sm" style="max-width: 480px">
        <div class="card-body">
            <h2 class="h5">Thông tin đặt hàng</h2>
            <form method="post" action="<?= url('order', 'store') ?>">
                <?= csrfField() ?>
                <label for="customer_name" class="form-label">Tên khách hàng</label>
                <input type="text" id="customer_name" name="customer_name" class="form-control mb-3"
                       maxlength="100" required>
                <button class="btn btn-success">Đặt hàng</button>
                <a href="<?= url('product', 'index') ?>" class="btn btn-link">Tiếp tục mua</a>
            </form>
        </div>
    </div>
<?php endif; ?>
