(() => {
    const page = document.querySelector('[data-laporan-page]');
    if (!page) return;

    const tabs = Array.from(page.querySelectorAll('[data-lap-tab]'));
    const panels = Array.from(page.querySelectorAll('[data-lap-panel]'));
    const searchInput = page.querySelector('[data-lap-search]');
    const statusSelect = page.querySelector('[data-lap-status]');
    const resetBtn = page.querySelector('[data-lap-reset]');
    const exportBtn = page.querySelector('[data-lap-export-csv]');
    const printBtn = page.querySelector('[data-lap-print]');
    const toastWrap = document.getElementById('lapToastWrap');

    const modalBackdrop = document.getElementById('lapDetailModal');
    const modalDl = document.getElementById('lapDetailList');
    const modalCloseButtons = Array.from(document.querySelectorAll('[data-lap-modal-close]'));

    const showToast = (message) => {
        if (!toastWrap) return;
        const el = document.createElement('div');
        el.className = 'lap-toast';
        el.textContent = message;
        toastWrap.appendChild(el);
        window.setTimeout(() => el.remove(), 3200);
    };

    const applyFilter = () => {
        const q = (searchInput?.value || '').trim().toLowerCase();
        const status = (statusSelect?.value || 'all').toLowerCase();
        const activePanel = panels.find((panel) => !panel.hidden);
        if (!activePanel) return;

        const rows = Array.from(activePanel.querySelectorAll('tbody tr[data-row]'));
        let visibleCount = 0;

        rows.forEach((row) => {
            const textMatch = !q || row.textContent.toLowerCase().includes(q);
            const rowStatus = (row.dataset.status || '').toLowerCase();
            const statusMatch = status === 'all' || rowStatus === status;
            const show = textMatch && statusMatch;
            row.hidden = !show;
            if (show) visibleCount += 1;
        });

        const emptyEl = activePanel.querySelector('[data-lap-empty]');
        if (emptyEl) emptyEl.hidden = visibleCount > 0;
    };

    const labels = {
    kode: 'Kode',
    tanggal: 'Tanggal',
    petani: 'Petani',
    berat: 'Berat',
    harga: 'Harga / kg',
    total: 'Total',
    pokok: 'Pokok',
    potongan: 'Terpotong',
    sisa: 'Sisa Piutang',
    status: 'Status',
};

page.addEventListener('click', (e) => {
    const btn = e.target.closest('[data-lap-detail]');
    if (!btn || !modalBackdrop || !modalDl) return;

    let payload = {};
    try {
        payload = JSON.parse(btn.dataset.lapDetail || '{}');
    } catch (err) {
        console.error('Gagal parse data-lap-detail:', err);
        return;
    }

    modalDl.innerHTML = Object.entries(payload)
        .map(([key, val]) => `<dt>${labels[key] || key}</dt><dd>${val}</dd>`)
        .join('');
    modalBackdrop.classList.add('is-open');
    modalBackdrop.setAttribute('aria-hidden', 'false');
});

    const closeModal = () => {
        if (!modalBackdrop) return;
        modalBackdrop.classList.remove('is-open');
        modalBackdrop.setAttribute('aria-hidden', 'true');
    };

    modalCloseButtons.forEach((btn) => btn.addEventListener('click', closeModal));
    modalBackdrop?.addEventListener('click', (e) => {
        if (e.target === modalBackdrop) closeModal();
    });

    exportBtn?.addEventListener('click', () => {
        const activePanel = panels.find((panel) => !panel.hidden);
        const table = activePanel?.querySelector('table');
        if (!table) return;

        const csvLines = [];
        table.querySelectorAll('tr').forEach((tr) => {
            if (tr.hidden) return;
            const cells = Array.from(tr.querySelectorAll('th, td'))
                .filter((cell) => !cell.classList.contains('lap-col-action'))
                .map((cell) => `"${cell.textContent.trim().replaceAll('"', '""')}"`);
            if (cells.length) csvLines.push(cells.join(','));
        });

        const blob = new Blob([csvLines.join('\n')], { type: 'text/csv;charset=utf-8;' });
        const url = URL.createObjectURL(blob);
        const a = document.createElement('a');
        a.href = url;
        a.download = `laporan-siperon-${activePanel.dataset.lapPanel}.csv`;
        a.click();
        URL.revokeObjectURL(url);
        showToast('CSV rekap aktif berhasil diunduh.');
    });

    printBtn?.addEventListener('click', () => {
        showToast('Menyiapkan tampilan cetak / PDF...');
        window.print();
    });
})();