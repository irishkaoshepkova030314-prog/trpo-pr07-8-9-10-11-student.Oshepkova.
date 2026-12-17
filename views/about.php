<?php
// views/about.php
/** @var array $page */
?>
<section>
    <h1>О магазине</h1>
    <p>«<?= e($page['store_name'] ?? '') ?>» — это <?= e($page['tagline'] ?? '') ?>.</p>
    <p>Проект реализован в рамках практической работы №7 (MVC).</p>
</section>