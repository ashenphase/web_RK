<?php $rows = array_filter($products, fn ($p) => in_array($p['id'], $saved)); ?>
<h1>Корзина</h1>
<?php if ($rows): ?>
    <h3>Итого <?= price(array_sum(array_column($rows, 'price'))) ?></h3>
    <?php cards($rows); ?>
<?php else: ?>
    <p>Корзина пуста. Добавляйте товары кнопкой «+».</p>
    <a class="btn" href="?page=shop">В магазин</a>
<?php endif; ?>
