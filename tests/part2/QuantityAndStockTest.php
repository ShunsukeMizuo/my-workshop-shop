<?php
declare(strict_types=1);

require_once __DIR__ . '/WorkshopOrderTestCase.php';

final class QuantityAndStockTest extends WorkshopOrderTestCase
{
    public function testTenUnitsCanBeOrderedAndAreDeductedFromStock(): void
    {
        $order = $this->placeOrder([1 => 10]);
        $item = query('SELECT quantity FROM order_items WHERE order_id=? AND product_id=?', [
            $order['id'],
            1,
        ])->fetch();

        self::assertSame(10, (int) $item['quantity']);
        self::assertSame(40, (int) query('SELECT stock FROM products WHERE id=?', [1])->fetchColumn());
    }

    public function testMoreThanTenUnitsOfOneProductCannotBeOrdered(): void
    {
        try {
            $this->placeOrder([1 => 11]);
            self::fail('1商品あたり11個の注文は拒否される必要があります。');
        } catch (DomainException) {
            self::assertSame(50, (int) query('SELECT stock FROM products WHERE id=?', [1])->fetchColumn());
            self::assertSame(0, (int) query('SELECT COUNT(*) FROM orders')->fetchColumn());
        }
    }

    public function testOrderCannotExceedAvailableStock(): void
    {
        query('UPDATE products SET stock=? WHERE id=?', [2, 1]);

        try {
            $this->placeOrder([1 => 3]);
            self::fail('在庫を超える注文は拒否される必要があります。');
        } catch (DomainException $error) {
            self::assertStringContainsString('在庫', $error->getMessage());
        }

        self::assertSame(2, (int) query('SELECT stock FROM products WHERE id=?', [1])->fetchColumn());
        self::assertSame(0, (int) query('SELECT COUNT(*) FROM orders')->fetchColumn());
    }
}
