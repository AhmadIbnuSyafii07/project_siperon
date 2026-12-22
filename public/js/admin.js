document.addEventListener('DOMContentLoaded', () => {
    const searchInput = document.querySelector('[data-admin-search]');
    if (searchInput) {
        searchInput.addEventListener('input', (event) => {
            const keyword = event.target.value.trim().toLowerCase();
            document.querySelectorAll('[data-searchable-row]').forEach((row) => {
                row.style.display = row.textContent.toLowerCase().includes(keyword) ? '' : 'none';
            });
        });
    }

    document.querySelectorAll('[data-confirm-action]').forEach((button) => {
        button.addEventListener('click', (event) => {
            const msg = button.getAttribute('data-confirm-action') || 'Lanjutkan aksi ini?';
            if (!window.confirm(msg)) {
                event.preventDefault();
            }
        });
    });
});