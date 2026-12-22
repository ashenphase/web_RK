<h1>Контакты</h1>
<section class="detail">
    <div id="about">
        <h2>ЗвукЦех</h2>
        <p>Электронная почта</p>
        <a href="mailto:<?= h($contactEmail) ?>"><?= h($contactEmail) ?></a>
    </div>
    <div>
        <h2>Обратная связь</h2>
        <?php if ($uid): ?>
            <form data-action="feedback">
                <label>
                    Сообщение
                    <textarea
                        required
                        name="message"
                        minlength="5"
                        maxlength="2000"
                        rows="6"
                    ></textarea>
                </label>
                <button class="btn">Отправить</button>
                <output></output>
            </form>
        <?php else: ?>
            <p>Войдите, чтобы отправить сообщение магазину.</p>
            <button class="btn" data-open="account">Войти</button>
        <?php endif; ?>
    </div>
</section>
