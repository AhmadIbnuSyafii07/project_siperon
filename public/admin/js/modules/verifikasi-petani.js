(() => {
    const root = document.querySelector('[data-verifikasi-app]');
    if (!root) return;

    const queue = root.querySelector('[data-ver-queue]');
    const searchEl = root.querySelector('[data-ver-search]');
    const filterBtns = Array.from(root.querySelectorAll('[data-ver-filter]'));
    const previewName = document.getElementById('verPreviewName');
    const previewMeta = document.getElementById('verPreviewMeta');
    const checks = Array.from(root.querySelectorAll('[data-ver-check]'));
    const approveBtn = root.querySelector('[data-ver-approve]');
    const rejectBtn = root.querySelector('[data-ver-reject]');
    const rejectModal = document.getElementById('verRejectModal');
    const rejectForm = document.getElementById('verRejectForm');
    const toastWrap = document.getElementById('verToastWrap');

    let activeFilter = 'all';
    let selectedItem = queue?.querySelector('.ver-item') || null;

    const toast = (msg) => {
        if (!toastWrap) return;
        const el = document.createElement('div');
        el.className = 'ver-toast';
        el.textContent = msg;
        toastWrap.appendChild(el);
        setTimeout(() => el.remove(), 3000);
    };

    const syncPreview = () => {
        queue?.querySelectorAll('.ver-item').forEach((el) => el.classList.toggle('is-selected', el === selectedItem));
        if (!selectedItem) return;
        if (previewName) previewName.textContent = selectedItem.dataset.nama || '-';
        if (previewMeta) {
            previewMeta.textContent = `${selectedItem.dataset.kode} · ${selectedItem.dataset.blok} · ${selectedItem.dataset.luas} ha`;
        }
        checks.forEach((cb) => { cb.checked = true; });
    };

    const applyFilter = () => {
        const q = (searchEl?.value || '').trim().toLowerCase();
        queue?.querySelectorAll('.ver-item').forEach((item) => {
            const st = item.dataset.status || 'menunggu';
            const matchFilter = activeFilter === 'all' || st === activeFilter;
            const matchText = !q || item.textContent.toLowerCase().includes(q);
            item.hidden = !(matchFilter && matchText);
        });
    };

    const setStatus = (item, nextStatus, note = '') => {
        if (!item) return;
        item.dataset.status = nextStatus;
        const pill = item.querySelector('[data-ver-pill]');
        if (pill) {
            pill.className = `ver-pill ver-pill--${nextStatus}`;
            pill.textContent = nextStatus.charAt(0).toUpperCase() + nextStatus.slice(1);
        }
        const noteEl = item.querySelector('[data-ver-note]');
        if (noteEl) {
            noteEl.textContent = note ? `Catatan: ${note}` : '';
            noteEl.hidden = !note;
        }
        applyFilter();
        toast(`Pengajuan ${item.dataset.nama} ditandai ${nextStatus}.`);
    };

    filterBtns.forEach((btn) => {
        btn.addEventListener('click', () => {
            activeFilter = btn.dataset.verFilter || 'all';
            filterBtns.forEach((b) => b.classList.toggle('is-active', b === btn));
            applyFilter();
        });
    });

    searchEl?.addEventListener('input', applyFilter);

    queue?.addEventListener('click', (e) => {
        const item = e.target.closest('.ver-item');
        if (!item) return;
        selectedItem = item;
        syncPreview();

        if (e.target.closest('[data-ver-row-approve]')) {
            setStatus(item, 'disetujui');
        } else if (e.target.closest('[data-ver-row-reject]')) {
            rejectModal?.classList.add('is-open');
        }
    });

    approveBtn?.addEventListener('click', () => {
        if (!selectedItem) return;
        const allChecked = checks.every((c) => c.checked);
        if (!allChecked) {
            toast('Centang semua checklist dokumen terlebih dahulu.');
            return;
        }
        setStatus(selectedItem, 'disetujui');
    });

    rejectBtn?.addEventListener('click', () => {
        if (!selectedItem) return;
        rejectModal?.classList.add('is-open');
    });

    rejectForm?.addEventListener('submit', (e) => {
        e.preventDefault();
        const reason = new FormData(rejectForm).get('alasan')?.toString().trim() || 'Dokumen belum lengkap';
        setStatus(selectedItem, 'ditolak', reason);
        rejectForm.reset();
        rejectModal?.classList.remove('is-open');
    });

    document.querySelectorAll('[data-ver-close]').forEach((btn) => {
        btn.addEventListener('click', () => rejectModal?.classList.remove('is-open'));
    });

    syncPreview();
})();