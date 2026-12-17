const toggle = document.getElementById('toggle-search');
const search = document.getElementById('search-input');
const categories = document.getElementById('nav-cat');
const links = document.getElementById('category-links');

if (toggle && search) {
    function setSearch(open) {
        search.disabled = !open;
        toggle.setAttribute('aria-expanded', String(open));
        if (open) search.focus();
    }
    toggle.addEventListener('click', () => setSearch(search.disabled));
    document.addEventListener('keydown', event => {
        if (event.key === 'Escape' && !search.disabled) {
            setSearch(false);
            toggle.focus();
        }
    });
}

if (categories && links) {
    function setCategories(open) {
        categories.setAttribute('aria-expanded', String(open));
        links.classList.toggle('visible-categories', open);
    }
    categories.addEventListener('click', () => setCategories(categories.getAttribute('aria-expanded') !== 'true'));
    links.addEventListener('keydown', event => {
        if (event.key === 'Escape' && categories.getAttribute('aria-expanded') === 'true') {
            setCategories(false);
            categories.focus();
        }
    });
}
