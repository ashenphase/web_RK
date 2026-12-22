<h1>Магазин</h1>
<div class="filters">
    <label>
        <?= icon('search') ?>
        <input
            id="search"
            type="search"
            placeholder="Поиск по каталогу"
            aria-label="Поиск по каталогу"
        />
    </label>
    <select id="category" aria-label="Категория">
        <option value="">Все категории</option>
        <?php foreach ($categories as $name => $id): ?>
            <option <?= ($_GET['category'] ?? '') === $name ? 'selected' : '' ?>>
                <?= h($name) ?>
            </option>
        <?php endforeach; ?>
    </select>
    <select id="sort" aria-label="Сортировка">
        <option value="0">По умолчанию</option>
        <option value="1">Сначала дешевле</option>
        <option value="-1">Сначала дороже</option>
    </select>
    <div class="views">
        <button aria-label="Таблица" title="Таблица"><?= icon('list') ?></button>
        <button aria-label="Карточки" title="Карточки"><?= icon('grid') ?></button>
    </div>
</div>
<div id="results" role="status"></div>
<div class="table">
    <table>
        <thead>
            <tr>
                <th>Фото</th>
                <th>Товар</th>
                <th>Описание</th>
                <th>Цена</th>
                <th>Корзина</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($products as $p): ?>
                <?php $url = '?page=product&id=' . $p['id']; ?>
                <tr data-category="<?= h($p['category']) ?>" data-price="<?= $p['price'] ?>">
                    <td>
                        <a href="<?= $url ?>"><?php photo($p['id'], $p['name']); ?></a>
                    </td>
                    <td>
                        <a href="<?= $url ?>">
                            <small><?= h($p['category']) ?></small>
                            <b><?= h($p['name']) ?></b>
                        </a>
                    </td>
                    <td><?= h($p['summary']) ?></td>
                    <td><?= price($p['price']) ?></td>
                    <td><?php saveButton($p); ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php cards($products); ?>
