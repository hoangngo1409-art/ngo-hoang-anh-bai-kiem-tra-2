<h1 class="h3 mb-3">Danh sách sản phẩm</h1>
<div class="row g-3">
<?php foreach ($products as $p): ?>
    <div class="col-sm-6 col-lg-3">
        <div class="card h-100 shadow-sm">
            <div class="card-body d-flex flex-column">
                <h2 class="h6 card-title"><?= e($p['name']) ?></h2>
                <p class="text-danger fw-bold fs-5 mb-1"><?= money($p['price']) ?></p>
                <p class="text-muted small">Còn lại: <?= (int) $p['quantity'] ?></p>
                <form method="post" action="<?= url('cart', 'add') ?>" class="input-group mt-auto">
                    <?= csrfField() ?>
                    <input type="hidden" name="id" value="<?= (int) $p['id'] ?>">
                    <input type="number" name="quantity" value="1" min="1" max="<?= (int) $p['quantity'] ?>"
                           class="form-control" aria-label="Số lượng">
                    <button class="btn btn-primary" <?= $p['quantity'] < 1 ? 'disabled' : '' ?>>Thêm vào giỏ</button>
                </form>
            </div>
        </div>
    </div>
<?php endforeach; ?>
</div>
