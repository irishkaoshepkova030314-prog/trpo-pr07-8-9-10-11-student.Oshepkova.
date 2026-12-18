<?php
/** @var array $deliveries */
/** @var array $cart */
/** @var array<string,string> $errors */
/** @var array<string,string> $old */
$old = $old ?? [];
$errors = $errors ?? [];
?>
<section>
    <h1>Оформление заказа</h1>

    <?php if (!empty($errors['cart'])): ?>
        <div class="flash flash-error"><?= e($errors['cart']) ?></div>
    <?php endif; ?>

    <form method="POST" action="/checkout/submit" class="checkout-form" novalidate>
        <input type="hidden" name="csrf" value="<?= e($_SESSION['csrf'] ?? '') ?>">

        <label>
            Имя
            <input type="text" name="name" value="<?= e($old['name'] ?? '') ?>" required>
            <?php if (!empty($errors['name'])): ?><span class="error"><?= e($errors['name']) ?></span><?php endif; ?>
        </label>

        <label>
            Email
            <input type="email" name="email" value="<?= e($old['email'] ?? '') ?>" required>
            <?php if (!empty($errors['email'])): ?><span class="error"><?= e($errors['email']) ?></span><?php endif; ?>
        </label>

        <label>
            Способ доставки
            <select name="delivery" required>
                <option value="">— выберите —</option>
                <?php foreach ($deliveries as $d): ?>
                    <option value="<?= e($d['id']) ?>" <?= ($old['delivery'] ?? '') === $d['id'] ? 'selected' : '' ?>>
                        <?= e($d['title']) ?> (+<?= number_format((float)$d['price'], 0, ',', ' ') ?> ₽)
                    </option>
                <?php endforeach; ?>
            </select>
            <?php if (!empty($errors['delivery'])): ?><span class="error"><?= e($errors['delivery']) ?></span><?php endif; ?>
        </label>

        <label>
            Адрес
            <input type="text" name="address" value="<?= e($old['address'] ?? '') ?>">
            <?php if (!empty($errors['address'])): ?><span class="error"><?= e($errors['address']) ?></span><?php endif; ?>
        </label>

        <label>
            Комментарий
            <textarea name="comment" rows="3"><?= e($old['comment'] ?? '') ?></textarea>
        </label>

        <p>Сумма товаров: <strong><?= number_format((float)$cart['total'], 0, ',', ' ') ?> ₽</strong></p>
        <button type="submit" class="btn-add">Оформить заказ</button>
    </form>
</section>