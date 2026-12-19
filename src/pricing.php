<?php
declare(strict_types=1);

function unitPrice(int $base, string $taxClass): int
{
    return intdiv($base * ($taxClass === '食品' ? 108 : 110), 100);
}

function shippingFee(int $subtotal): int
{
    return $subtotal >= 5000 ? 0 : 880;
}

function giftWrappingFee(bool $selected): int
{
    return $selected ? 330 : 0;
}
