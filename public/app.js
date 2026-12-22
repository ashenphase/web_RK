const $ = (s) => document.querySelector(s);
const all = (s) => [...document.querySelectorAll(s)];
const { token, auth, page } = document.body.dataset;

// Вход и регистрация
const account = $('#account');
all('[data-open]').forEach((button) => (button.onclick = () => account.showModal()));
$('.close').onclick = () => account.close();
const toggle = $('#switch');
if (toggle)
    toggle.onclick = () => {
        const form = toggle.form;
        const register = form.dataset.action === 'login';
        form.dataset.action = register ? 'register' : 'login';
        form.password.autocomplete = register ? 'new-password' : 'current-password';
        $('#account h2').textContent = register ? 'Регистрация' : 'Вход';
        $('#account .btn').textContent = register ? 'Зарегистрироваться' : 'Войти';
        toggle.textContent = register ? 'Уже есть аккаунт' : 'Создать аккаунт';
        form.querySelector('output').textContent = '';
    };

async function post(action, fields) {
    try {
        const response = await fetch('./', {
            method: 'POST',
            body: new URLSearchParams({ ...fields, action, token }),
        });
        return await response.json();
    } catch {
        return { ok: false, message: 'Ошибка соединения. Повторите попытку.' };
    }
}
all('form').forEach(
    (form) =>
        (form.onsubmit = async (event) => {
            event.preventDefault();
            const action = form.dataset.action;
            const submit = form.querySelector('.btn');
            submit.disabled = true;
            const result = await post(action, Object.fromEntries(new FormData(form)));
            submit.disabled = false;
            form.querySelector('output').textContent = result.message;
            if (!result.ok) return;
            if (action === 'feedback') form.reset();
            else location.reload();
        }),
);

// Корзина
let timeout;
all('.save').forEach(
    (button) =>
        (button.onclick = async () => {
            if (auth === '0') return account.showModal();
            const product = button.dataset.id;
            const add = button.ariaPressed !== 'true';
            const buttons = all('[data-id="' + product + '"]');
            buttons.forEach((b) => (b.disabled = true));
            const result = await post(add ? 'add' : 'remove', { product });
            buttons.forEach((b) => (b.disabled = false));
            if (result.ok) {
                if (page === 'list') return location.reload();
                buttons.forEach((b) => {
                    b.ariaPressed = String(add);
                    b.ariaLabel = b.title = add ? 'Убрать из корзины' : 'В корзину';
                    if (b.querySelector('span')) b.querySelector('span').textContent = b.title;
                });
                $('#count').textContent = Number($('#count').textContent) + (add ? 1 : -1);
            }
            const toast = $('#toast');
            toast.textContent =
                result.message || (add ? 'Добавлено в корзину' : 'Удалено из корзины');
            toast.hidden = false;
            clearTimeout(timeout);
            timeout = setTimeout(() => (toast.hidden = true), 2200);
        }),
);

// Слайдер
if (page === 'home') {
    const slides = all('.slide'),
        dots = all('.dots button');
    let index = 0,
        timer,
        start;
    const hero = $('.hero');
    function show(i) {
        index = (i + slides.length) % slides.length;
        slides.forEach((s, j) => {
            s.hidden = j !== index;
            dots[j].ariaPressed = String(j === index);
        });
    }
    function play() {
        clearInterval(timer);
        if (!matchMedia('(prefers-reduced-motion: reduce)').matches)
            timer = setInterval(() => show(index + 1), 7500);
    }
    dots.forEach((b, i) => (b.onclick = () => show(i)));
    all('.controls button').forEach((b, i) => (b.onclick = () => show(index + (i ? 1 : -1))));
    hero.onmouseenter = hero.onfocusin = () => clearInterval(timer);
    hero.onmouseleave = hero.onfocusout = play;
    hero.ontouchstart = (e) => (start = e.touches[0].clientX);
    hero.ontouchend = (e) => {
        const delta = start - e.changedTouches[0].clientX;
        if (Math.abs(delta) > 50) show(index + Math.sign(delta));
    };
    play();
}

// Поиск, фильтрация и вид каталога
if (page === 'shop') {
    const search = $('#search'),
        category = $('#category'),
        sort = $('#sort');
    const groups = [$('.table'), $('.cards')];
    const collections = [$('tbody'), $('.cards')].map((parent) => ({
        parent,
        rows: [...parent.children],
    }));
    function filter() {
        const words = search.value.toLowerCase().trim().split(/\s+/);
        for (const { parent, rows } of collections) {
            let count = 0;
            const ordered = [...rows].sort(
                (a, b) => sort.value * (a.dataset.price - b.dataset.price),
            );
            for (const row of ordered) {
                const text = row.textContent.toLowerCase();
                row.hidden =
                    (category.value && category.value !== row.dataset.category) ||
                    !words.every((w) => text.includes(w));
                if (!row.hidden) count++;
                parent.append(row);
            }
            $('#results').textContent = count
                ? 'Найдено товаров: ' + count
                : 'Ничего не найдено. Измените запрос или категорию.';
        }
    }
    function view(index) {
        groups.forEach((g, i) => (g.hidden = i !== index));
        all('.views button').forEach((b, i) => (b.ariaPressed = String(i === index)));
        localStorage.setItem('view', index);
    }
    all('.views button').forEach((b, i) => (b.onclick = () => view(i)));
    all('tbody tr').forEach(
        (row) =>
            (row.onclick = (e) => {
                if (!e.target.closest('button,a')) location.href = row.querySelector('a').href;
            }),
    );
    search.oninput = category.onchange = sort.onchange = filter;
    view(Number(localStorage.getItem('view') ?? (innerWidth < 700 ? 1 : 0)));
    filter();
    if (location.hash === '#search') search.focus();
}
