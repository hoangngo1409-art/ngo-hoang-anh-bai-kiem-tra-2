<?php
// Giỏ hàng lưu trong $_SESSION['cart'], khóa là id sản phẩm
class Cart
{
    public static function items(): array
    {
        return $_SESSION['cart'] ?? [];
    }

    // Thêm sản phẩm; đã có thì cộng dồn, không vượt quá tồn kho
    public static function add(array $product, int $qty): bool
    {
        $id = (int) $product['id'];
        $newQty = ($_SESSION['cart'][$id]['quantity'] ?? 0) + $qty;

        if ($newQty > (int) $product['quantity']) {
            return false;
        }

        $_SESSION['cart'][$id] = [
            'id'       => $id,
            'name'     => $product['name'],
            'price'    => (float) $product['price'],
            'quantity' => $newQty,
        ];
        return true;
    }

    public static function remove(int $id): void
    {
        unset($_SESSION['cart'][$id]);
    }

    public static function total(): float
    {
        $total = 0;
        foreach (self::items() as $item) {
            $total += $item['price'] * $item['quantity'];
        }
        return $total;
    }

    public static function count(): int
    {
        return array_sum(array_column(self::items(), 'quantity'));
    }

    public static function clear(): void
    {
        unset($_SESSION['cart']);
    }
}
