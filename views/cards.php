<div class="cards">
    <?php foreach ($rows as $p): ?>
        <article data-category="<?= h($p['category']) ?>" data-price="<?= $p['price'] ?>">
            <a href="?page=product&id=<?= $p['id'] ?>">
                <div class="picture"><?php photo($p['id'], $p['name']); ?></div>
                <small><?= h($p['category']) ?></small>
                <h3><?= h($p['name']) ?></h3>
                <p><?= h($p['summary']) ?></p>
            </a>
            <strong><?= price($p['price']) ?></strong>
            <?php saveButton($p); ?>
        </article>
    <?php endforeach; ?>
</div>
