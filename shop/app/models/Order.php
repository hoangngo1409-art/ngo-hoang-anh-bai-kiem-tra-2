<?php
class Order
{
    // Lưu đơn hàng và trừ tồn kho trong cùng một transaction
    public static function create(string $customerName, float $total, array $items): int
    {
        $pdo = db();
        $pdo->beginTransaction();
        try {
            $update = $pdo->prepare(
                'UPDATE products SET quantity = quantity - ? WHERE id = ? AND quantity >= ?'
            );
            foreach ($items as $item) {
                $update->execute([$item['quantity'], $item['id'], $item['quantity']]);
                if ($update->rowCount() === 0) {
                    throw new RuntimeException("Sản phẩm \"{$item['name']}\" không đủ số lượng.");
                }
            }

            $insert = $pdo->prepare('INSERT INTO orders (customer_name, total_amount) VALUES (?, ?)');
            $insert->execute([$customerName, $total]);
            $orderId = (int) $pdo->lastInsertId();

            $pdo->commit();
            return $orderId;
        } catch (Throwable $e) {
            $pdo->rollBack();
            throw $e;
        }
    }
}
