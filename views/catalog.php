<?php
// views/catalog.php
/** @var array $items */
?>
<section>
    <h1>Каталог</h1>
    <div class="catalog-grid">
        <?php foreach ($items as $item): ?>
            <article class="card">
                <h2><?= e($item['title']) ?></h2>
                <p>Цена: <?= (int)$item['price'] ?> ₽</p>
            </article>
        <?php endforeach; ?>
    </div>
</section>