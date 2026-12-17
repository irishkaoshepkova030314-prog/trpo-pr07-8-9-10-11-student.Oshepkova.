<?php
/** @var array{items: array<int,array{product:App\Model\Product,qty:int,sum:float}>, total: float, count: int} $details */
/** @var ?string $flash */
?>
<section>
    <h1>Корзина</h1>

    <?php if ($flash): ?>
        <div class="flash"><?= e($flash) ?></div>
    <?php endif; ?>

    <?php if (empty($details['items'])): ?>
        <p>Ваша корзина пуста. <a href="/catalog">Перейти в каталог</a></p>
    <?php else: ?>
        <table class="cart-table">
            <thead>
                <tr>
                    <th>Товар</th>
                    <th>Цена</th>
                    <th>Кол-во</th>
                    <th>Сумма</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($details['items'] as $line): ?>
                    <?php $p = $line['product']; ?>
                    <tr>
                        <td><a href="/catalog/<?= $p->id ?>"><?= e($p->name) ?></a></td>
                        <td><?= e($p->formattedPrice()) ?></td>
                        <td>
                            <form method="POST" action="/cart/update" class="qty-form">
                                <input type="hidden" name="product_id" value="<?= $p->id ?>">
                                <input type="number" name="qty" value="<?= $line['qty'] ?>" min="1" max="99">
                                <button type="submit">OK</button>
                            </form>
                        </td>
                        <td><?= number_format($line['sum'], 0, ',', ' ') ?> ₽</td>
                        <td>
                            <form method="POST" action="/cart/remove">
                                <input type="hidden" name="product_id" value="<?= $p->id ?>">
                                <button type="submit" class="btn-remove">Удалить</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
            <tfoot>
                <tr>
                    <th colspan="3">Итого</th>
                    <th colspan="2"><?= number_format($details['total'], 0, ',', ' ') ?> ₽</th>
                </tr>
            </tfoot>
        </table>

        <p style="margin-top: 1rem;">
            <a class="btn-add" href="/checkout">Оформить заказ</a>
        </p>
    <?php endif; ?>
</section>