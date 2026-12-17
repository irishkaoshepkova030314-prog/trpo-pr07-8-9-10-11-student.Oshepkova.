<?php
/** @var array $order */
?>
<section>
    <h1>Заказ оформлен</h1>
    <p>Номер заказа: <strong><?= e($order['number'] ?? '') ?></strong></p>
    <p>Способ доставки: <strong><?= e($order['delivery_title'] ?? '') ?></strong>
        (<?= number_format((float)($order['delivery_price'] ?? 0), 0, ',', ' ') ?> ₽)</p>
    <p>Итого: <strong><?= number_format((float)($order['total'] ?? 0), 0, ',', ' ') ?> ₽</strong></p>
    <p><a href="/catalog">Вернуться в каталог</a></p>
</section>