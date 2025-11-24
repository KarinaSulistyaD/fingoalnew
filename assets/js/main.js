// assets/js/main.js

document.addEventListener('click', function (e) {
    if (e.target.matches('[data-confirm]')) {
        const message = e.target.getAttribute('data-confirm') || 'Yakin?';
        if (!confirm(message)) {
            e.preventDefault();
        }
    }
});
