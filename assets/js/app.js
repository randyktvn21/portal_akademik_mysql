document.addEventListener('DOMContentLoaded', () => {
    const button = document.querySelector('[data-toggle-sidebar]');
    const sidebar = document.getElementById('sidebar');
    if (button && sidebar) {
        button.addEventListener('click', () => sidebar.classList.toggle('open'));
    }

    document.querySelectorAll('[data-confirm]').forEach((item) => {
        item.addEventListener('click', (event) => {
            if (!window.confirm(item.dataset.confirm || 'Yakin melanjutkan?')) {
                event.preventDefault();
            }
        });
    });
});
