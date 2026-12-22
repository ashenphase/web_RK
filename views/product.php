<a class="back" href="?page=shop">← Вернуться в магазин</a>
<section class="detail">
    <div class="picture"><?php photo($item['id'], $item['name'], false); ?></div>
    <div>
        <small><?= h($item['category']) ?></small>
        <h1><?= h($item['name']) ?></h1>
        <p><?= h($item['summary']) ?>. <?= h($item['description']) ?></p>
        <h3>Характеристики</h3>
        <?php foreach (json_decode($item['specs'], true) as $k => $v): ?>
            <div class="spec">
                <?= h($k) ?>
                <b><?= h($v) ?></b>
            </div>
        <?php endforeach; ?>
        <h2><?= price($item['price']) ?></h2>
        <p class="stock">В наличии — <?= $item['stock'] ?> шт.</p>
        <?php saveButton($item, true); ?>
    </div>
</section>
