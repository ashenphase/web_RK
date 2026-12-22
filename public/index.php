<?php
require dirname(__DIR__) . '/backend.php';
require dirname(__DIR__) . '/views/components.php';

$contactEmail = 'klimvlad07@mail.com';
$navigation = ['home' => 'Главная', 'shop' => 'Магазин', 'contacts' => 'Контакты'];
$activePage = $page === 'product' ? 'shop' : $page;
$template = dirname(__DIR__) . '/views/' . $page . '.php';
?>
<!doctype html>
<html lang="ru">
    <head>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1" />
        <title><?= h($titles[$page]) ?> · ЗвукЦех</title>
        <link rel="stylesheet" href="style.css" />
        <script defer src="app.js"></script>
    </head>
    <body data-page="<?= $page ?>" data-token="<?= $token ?>" data-auth="<?= $uid ? 1 : 0 ?>">
        <header id="top">
            <div class="wrap bar">
                <?php logo(); ?>
                <nav>
                    <?php foreach ($navigation as $key => $name): ?>
                        <a class="<?= $activePage === $key ? 'active' : '' ?>" href="?page=<?= $key ?>"><?= $name ?></a>
                    <?php endforeach; ?>
                    <a href="./#about">О нас</a>
                </nav>
                <div class="actions">
                    <a href="?page=shop#search" aria-label="Поиск"><?= icon('search') ?></a>
                    <?php if ($uid): ?>
                        <a href="?page=list">
                            Корзина (<span id="count"><?= count($saved) ?></span>)
                        </a>
                    <?php endif; ?>
                    <button class="login" data-open="account"><?= icon('user') ?><?= $uid ? 'Профиль' : 'Войти' ?></button>
                </div>
            </div>
        </header>

        <main class="wrap">
            <?php require $template; ?>
        </main>

        <footer>
            <div class="wrap">
                <?php logo(); ?>
                <div>
                    <a href="./#categories">Категории</a>
                    <a href="./#popular">Выбор студии</a>
                    <a href="#top">Наверх ↑</a>
                </div>
                <div>
                    <a href="mailto:<?= h($contactEmail) ?>"><?= h($contactEmail) ?></a>
                    <a href="?page=contacts">Обратная связь</a>
                </div>
                <div>© <?= date('Y') ?> ЗвукЦех</div>
            </div>
        </footer>
        <dialog id="account">
            <button class="close" aria-label="Закрыть"><?= icon('close') ?></button>
            <?php if ($uid): ?>
                <h2>Профиль</h2>
                <p><?= h($_SESSION['email']) ?></p>
                <p><a href="?page=contacts">Обратная связь →</a></p>
                <form data-action="logout">
                    <button class="btn">Выйти</button>
                    <output></output>
                </form>
            <?php else: ?>
                <h2>Вход</h2>
                <form data-action="login">
                    <label>
                        Электронная почта
                        <input type="email" name="email" autocomplete="email" required />
                    </label>
                    <label>
                        Пароль
                        <input
                            type="password"
                            autocomplete="current-password"
                            name="password"
                            placeholder="Минимум 8 символов"
                            minlength="8"
                            required
                        />
                    </label>
                    <output></output>
                    <button class="btn">Войти</button>
                    <button type="button" id="switch">Создать аккаунт</button>
                </form>
            <?php endif; ?>
        </dialog>
        <div id="toast" role="status" hidden></div>
    </body>
</html>
