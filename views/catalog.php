<?php
/** @var App\Model\Product[] $items */
/** @var App\Model\Category[] $categories */
/** @var ?int $currentCategory */
/** @var string $currentSort */
?>
<section>
    <h1>Каталог</h1>

    <form method="GET" action="/catalog" class="filters">
        <label>
            Категория:
            <select name="category">
                <option value="">Все</option>
                <?php foreach ($categories as $cat): ?>
                    <option value="<?= $cat->id ?>" <?= $currentCategory === $cat->id ? 'selected' : '' ?>>
                        <?= e($cat->name) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </label>
        <label>
            Сортировка:
            <select name="sort">
                <option value="name" <?= $currentSort === 'name' ? 'selected' : '' ?>>По названию</option>
                <option value="price_asc" <?= $currentSort === 'price_asc' ? 'selected' : '' ?>>Цена ↑</option>
                <option value="price_desc" <?= $currentSort === 'price_desc' ? 'selected' : '' ?>>Цена ↓</option>
            </select>
        </label>
        <button type="submit">Применить</button>
    </form>

    <?php if (empty($items)): ?>
        <p>Товаров в этой категории нет.</p>
    <?php else: ?>
        <div class="catalog-grid">
            <?php foreach ($items as $product): ?>
                <article class="card">
                    <h2><a href="/catalog/<?= $product->id ?>"><?= e($product->name) ?></a></h2>
                    <p>Цена: <?= e($product->formattedPrice()) ?></p>

                    <form method="POST" action="/cart/add">
                        <input type="hidden" name="product_id" value="<?= $product->id ?>">
                        <button type="submit" class="btn-add">В корзину</button>
                    </form>
                </article>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>