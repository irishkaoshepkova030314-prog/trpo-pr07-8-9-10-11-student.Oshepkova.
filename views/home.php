<?php
// views/home.php
/** @var array $page */
?>
<section class="hero">
    <h1><?= e($page['store_name'] ?? '') ?></h1>
    <p class="tagline"><?= e($page['tagline'] ?? '') ?></p>

    <?php if (!empty($page['benefits'])): ?>
        <h2>Преимущества</h2>
        <ul class="benefits">
            <?php foreach ($page['benefits'] as $benefit): ?>
                <li><?= e((string)$benefit) ?></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>
</section>