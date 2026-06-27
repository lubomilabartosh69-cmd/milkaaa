document.addEventListener('DOMContentLoaded', () => {
    const header = document.getElementById('header');
    const burger = document.getElementById('burger');
    const nav = document.getElementById('nav');

    if (header) {
        window.addEventListener('scroll', () => {
            header.classList.toggle('scrolled', window.scrollY > 50);
        });
    }

    if (burger && nav) {
        burger.addEventListener('click', () => {
            burger.classList.toggle('active');
            nav.classList.toggle('open');
        });

        nav.querySelectorAll('.nav-link').forEach(link => {
            link.addEventListener('click', () => {
                burger.classList.remove('active');
                nav.classList.remove('open');
            });
        });
    }

    document.querySelectorAll('.toast').forEach(toast => {
        setTimeout(() => {
            toast.style.opacity = '0';
            toast.style.transition = 'opacity 0.5s';
            setTimeout(() => toast.remove(), 500);
        }, 4000);
    });

    document.querySelectorAll('[data-auto-submit]').forEach(select => {
        select.addEventListener('change', () => select.form?.submit());
    });

    const favoriteButtons = document.querySelectorAll('[data-favorite]');
    const favoritesKey = 'casetone_favorites';
    const getFavorites = () => JSON.parse(localStorage.getItem(favoritesKey) || '[]');
    const setFavorites = items => localStorage.setItem(favoritesKey, JSON.stringify(items));

    favoriteButtons.forEach(button => {
        const id = button.dataset.favorite;
        const sync = () => {
            const active = getFavorites().includes(id);
            button.classList.toggle('active', active);
            button.textContent = active ? '♥' : '♡';
        };

        sync();
        button.addEventListener('click', () => {
            const favorites = getFavorites();
            const next = favorites.includes(id)
                ? favorites.filter(item => item !== id)
                : [...favorites, id];
            setFavorites(next);
            sync();
        });
    });

    const compareChecks = document.querySelectorAll('[data-compare]');
    const compareOpen = document.querySelector('[data-compare-open]');
    const compareModal = document.querySelector('[data-compare-modal]');
    const compareContent = document.querySelector('[data-compare-content]');
    const compareClose = document.querySelector('[data-compare-close]');

    const escapeHtml = value => String(value).replace(/[&<>'"]/g, char => ({
        '&': '&amp;',
        '<': '&lt;',
        '>': '&gt;',
        "'": '&#039;',
        '"': '&quot;'
    }[char]));

    const selectedProducts = () => [...compareChecks]
        .filter(input => input.checked)
        .map(input => input.closest('.product-card'))
        .filter(Boolean)
        .map(card => ({
            name: card.dataset.name,
            price: Number(card.dataset.price || 0).toLocaleString('ru-RU') + ' ₽',
            material: card.dataset.material,
            stock: card.dataset.stock + ' шт.',
            category: card.dataset.category
        }));

    const renderCompare = () => {
        const items = selectedProducts();
        if (compareOpen) {
            compareOpen.disabled = items.length < 2;
            compareOpen.textContent = items.length > 0 ? 'Сравнить выбранные (' + items.length + ')' : 'Сравнить выбранные';
        }

        if (!compareContent) return;

        if (items.length < 2) {
            compareContent.innerHTML = '<p class="product-detail-desc">Выберите минимум два товара в каталоге.</p>';
            return;
        }

        const rows = [
            ['Товар', 'name'],
            ['Категория', 'category'],
            ['Материал', 'material'],
            ['Цена', 'price'],
            ['Наличие', 'stock']
        ];

        compareContent.innerHTML = '<table class="compare-table"><tbody>' + rows.map(([label, key]) => (
            '<tr><th>' + label + '</th>' + items.map(item => '<td>' + escapeHtml(item[key]) + '</td>').join('') + '</tr>'
        )).join('') + '</tbody></table>';
    };

    compareChecks.forEach(input => input.addEventListener('change', renderCompare));

    if (compareOpen && compareModal) {
        compareOpen.addEventListener('click', () => {
            renderCompare();
            compareModal.classList.add('open');
            compareModal.setAttribute('aria-hidden', 'false');
        });
    }

    const closeCompare = () => {
        if (!compareModal) return;
        compareModal.classList.remove('open');
        compareModal.setAttribute('aria-hidden', 'true');
    };

    compareClose?.addEventListener('click', closeCompare);
    compareModal?.addEventListener('click', event => {
        if (event.target === compareModal) closeCompare();
    });
    document.addEventListener('keydown', event => {
        if (event.key === 'Escape') closeCompare();
    });

    renderCompare();
});
