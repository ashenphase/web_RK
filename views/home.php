<section class="hero" aria-label="Подборка студийного оборудования">
    <?php foreach (array_slice($products, 0, 3) as $i => $p): ?>
        <?php $parts = explode(' ', $p['name'], 2); ?>
        <div class="slide" <?= $i ? 'hidden' : '' ?>>
            <div class="copy">
                <div class="tag"><?= h($p['category']) ?></div>
                <h1>
                    <?= h($parts[0]) ?>
                    <br />
                    <?= h($parts[1] ?? '') ?>
                </h1>
                <p><?= h($p['summary']) ?></p>
                <a class="btn" href="?page=product&id=<?= $p['id'] ?>">Подробнее <?= icon('arrow') ?></a>
            </div>
            <div class="art"><?php photo($p['id'], $p['name'], false); ?></div>
        </div>
    <?php endforeach; ?>
    <div class="controls">
        <button class="round" aria-label="Предыдущий слайд"><?= icon('prev') ?></button>
        <button class="round" aria-label="Следующий слайд"><?= icon('next') ?></button>
    </div>
    <div class="dots">
        <?php for ($i = 0; $i < 3; $i++): ?>
            <button aria-label="Слайд <?= $i + 1 ?>" aria-pressed="<?= $i ? 'false' : 'true' ?>"></button>
        <?php endfor; ?>
    </div>
</section>

<section id="categories">
    <div class="heading">
        <h2>Категории</h2>
        <a href="?page=shop">Весь каталог <?= icon('arrow') ?></a>
    </div>
    <div class="categories">
        <?php foreach ($categories as $name => $id): ?>
            <a href="?page=shop&category=<?= urlencode($name) ?>">
                <h3><?= h($name) ?></h3>
                <?php photo($id); ?>
                <span><?= icon('arrow') ?></span>
            </a>
        <?php endforeach; ?>
    </div>
</section>

<section id="popular">
    <h2>Выбор студии</h2>
    <?php cards($featured); ?>
</section>

<section id="about">
    <h2>О магазине</h2>
    <p>
        ЗвукЦех — магазин оборудования для домашних и профессиональных студий. Помогаем собрать
        комплект под вашу задачу, от первого подкаста до многоканальной записи группы.
    </p>
    <a class="btn" href="?page=contacts">Связаться с нами <?= icon('arrow') ?></a>
</section>
