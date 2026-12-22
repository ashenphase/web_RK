<?php

function icon($name)
{
    $paths = [
        'user' => 'M16 8a4 4 0 1 1-8 0 4 4 0 1 1 8 0M4 21a8 7 0 0 1 16 0',
        'search' => 'M17 10a7 7 0 1 1-14 0 7 7 0 1 1 14 0M15 15l6 6',
        'arrow' => 'M4 12h16m-7-7 7 7-7 7',
        'next' => 'M9 5l7 7-7 7',
        'prev' => 'M15 5l-7 7 7 7',
        'plus' => 'M5 12h14M12 5v14',
        'check' => 'M4 12l5 5L20 6',
        'close' => 'M5 5l14 14M5 19 19 5',
        'list' => 'M3 5h18M3 12h18M3 19h18',
        'grid' => 'M3 3h7v7H3zM14 3h7v7h-7zM3 14h7v7H3zM14 14h7v7h-7z',
    ];
    return '<svg aria-hidden="true" viewBox="0 0 24 24"><path d="' . $paths[$name] . '"/></svg>';
}

function photo($id, $name = '', $lazy = true)
{
    echo '<img ' .
        ($lazy ? 'loading="lazy"' : '') .
        ' src="photos/' .
        (int) $id .
        '.jpg" alt="' .
        h($name) .
        '">';
}

function saveButton($p, $full = false)
{
    global $saved;
    $in = in_array($p['id'], $saved);
    $label = $in ? 'Убрать из корзины' : 'В корзину';
    ?>
    <button
        class="save <?= $full ? 'btn' : 'round' ?>"
        data-id="<?= $p['id'] ?>"
        aria-label="<?= $label ?>"
        title="<?= $label ?>"
        aria-pressed="<?= $in ? 'true' : 'false' ?>"
    >
        <?= icon('plus') ?>
        <?= icon('check') ?>
        <?php if ($full): ?>
            <span><?= $label ?></span>
        <?php endif; ?>
    </button>
    <?php
}

function logo()
{
    ?>
    <a class="logo" href="./">
        <svg viewBox="0 0 40 40">
            <path d="M4 17v6M12 10v20M20 3v34M28 12v16M36 16v8"/>
        </svg>
        ЗвукЦех
    </a>
    <?php
}

function cards($rows)
{
    require __DIR__ . '/cards.php';
}
