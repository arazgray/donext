const toggle = document.getElementById('toggle-search');
const search = document.getElementById('search-input');
if (toggle && search) {
    toggle.addEventListener('click', event => {
        event.preventDefault();
        const open = toggle.getAttribute('aria-expanded') !== 'true';
        toggle.setAttribute('aria-expanded', String(open));
        search.style.width = open ? '150px' : '0';
        if (open) search.focus();
    });
}
