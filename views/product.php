<?php
// views/product.php
/** @var App\Model\Product $product */
?>
<section>
    <h1><?= e($product->name) ?></h1>
    <p>Цена: <?= e($product->formattedPrice()) ?></p>
    <p>На складе: <?= $product->stock ?> шт.</p>
    <p>Категория ID: <?= $product->categoryId ?></p>
    <a href="/catalog">← Назад в каталог</a>
</section>