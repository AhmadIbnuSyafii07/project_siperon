(() => {
    const root = document.querySelector('[data-petani-app]');
    if (!root) return;

    const tbody = root.querySelector('[data-petani-tbody]');
    const searchEl = root.querySelector('[data-petani-search]');
    const blokEl = root.querySelector('[data-petani-blok]');
    const statusEl = root.querySelector('[data-petani-status]');
    const resetEl = root.querySelector('[data-petani-reset]');
    const exportEl = root.querySelector('[data-petani-export]');
    const toastWrap = document.getElementById('ptnToastWrap');

    const formModal = document.getElementById('ptnFormModal');
    const detailModal = document.getElementById('ptnDetailModal');
    const form = document.getElementById('ptnForm');
    const formTitle = document.getElementById('ptnFormTitle');

    let editingRow = null;

    const toast = (msg) => {
        if (!toastWrap) return;
        const item = document.createElement('div');
        item.className = 'ptn-toast';
        item.textContent = msg;
        toastWrap.appendChild(item);
        setTimeout(() => item.remove(), 3000);
    };

    const filterRows = () => {
        const q = (searchEl?.value || '').trim().toLowerCase();
        const blok = (blokEl?.value || 'all').toLowerCase();
        const status = (statusEl?.value || 'all').toLowerCase();
        let visible = 0;

        tbody?.querySelectorAll('tr[data-row]').forEach((tr) => {
            const matchText = !q || tr.textContent.toLowerCase().includes(q);
            const matchBlok = blok === 'all' || (tr.dataset.blok || '').toLowerCase() === blok;
            const matchStatus = status === 'all' || (tr.dataset.status || '').toLowerCase() === status;
            const show = matchText && matchBlok && matchStatus;
            tr.hidden = !show;
            if (show) visible += 1;
        });

        const empty = root.querySelector('[data-petani-empty]');
        if (empty) empty.hidden = visible > 0;
    };

    const openModal = (modal) => {
        if (!modal) return;
        modal.classList.add('is-open');
        modal.setAttribute('aria-hidden', 'false');
    };

    const closeModals = () => {
        [formModal, detailModal].forEach((m) => {
            if (!m) return;
            m.classList.remove('is-open');
            m.setAttribute('aria-hidden', 'true');
        });
    };

    const readRowData = (tr) => ({
        kode: tr.dataset.kode || '',
        nama: tr.dataset.nama || '',
        nik: tr.dataset.nik || '',
        hp: tr.dataset.hp || '',
        blok: tr.dataset.blok || '',
        luas: tr.dataset.luas || '',
        piutang: tr.dataset.piutang || 'Rp0',
        status: tr.dataset.status || 'aktif',
    });

    const writeRowData = (tr, data) => {
        Object.assign(tr.dataset, data);
        tr.innerHTML = `
            <td><strong>${data.kode}</strong></td>
            <td>
                <div><strong>${data.nama}</strong></div>
                <div style="font-size:11px;color:var(--ptn-muted);">NIK: ${data.nik} · ${data.hp}</div>
            </td>
            <td>${data.blok}</td>
            <td>${data.luas} ha</td>
            <td><strong>${data.piutang}</strong></td>
            <td><span class="ptn-badge ${data.status === 'aktif' ? 'ptn-badge--ok' : 'ptn-badge--off'}">${data.status === 'aktif' ? 'Aktif' : 'Nonaktif'}</span></td>
            <td>
                <div style="display:flex;gap:6px;flex-wrap:wrap;">
                    <button type="button" class="ptn-btn ptn-btn--outline ptn-btn--sm" data-ptn-detail>Profil</button>
                    <button type="button" class="ptn-btn ptn-btn--outline ptn-btn--sm" data-ptn-edit>Edit</button>
                    <button type="button" class="ptn-btn ptn-btn--outline ptn-btn--sm" data-ptn-toggle>${data.status === 'aktif' ? 'Nonaktifkan' : 'Aktifkan'}</button>
                </div>
            </td>
        `;
    };

    root.querySelector('[data-ptn-add]')?.addEventListener('click', () => {
        editingRow = null;
        form?.reset();
        if (formTitle) formTitle.textContent = 'Tambah Data Petani';
        const nextNum = (tbody?.querySelectorAll('tr[data-row]').length || 0) + 1;
        form.elements.kode.value = `PTN-${String(nextNum).padStart(3, '0')}`;
        openModal(formModal);
    });

    tbody?.addEventListener('click', (e) => {
        const tr = e.target.closest('tr[data-row]');
        if (!tr) return;
        const data = readRowData(tr);

        if (e.target.closest('[data-ptn-detail]')) {
            const dl = document.getElementById('ptnDetailBody');
            if (dl) {
                dl.innerHTML = `
                    <p><strong>Kode:</strong> ${data.kode}</p>
                    <p><strong>Nama:</strong> ${data.nama}</p>
                    <p><strong>NIK / HP:</strong> ${data.nik} / ${data.hp}</p>
                    <p><strong>Blok &amp; Luas:</strong> ${data.blok} (${data.luas} ha)</p>
                    <p><strong>Piutang Aktif:</strong> ${data.piutang}</p>
                    <p><strong>Status:</strong> ${data.status}</p>
                `;
            }
            openModal(detailModal);
        } else if (e.target.closest('[data-ptn-edit]')) {
            editingRow = tr;
            if (formTitle) formTitle.textContent = 'Edit Data Petani';
            Object.entries(data).forEach(([k, v]) => {
                if (form?.elements[k]) form.elements[k].value = v;
            });
            openModal(formModal);
        } else if (e.target.closest('[data-ptn-toggle]')) {
            data.status = data.status === 'aktif' ? 'nonaktif' : 'aktif';
            writeRowData(tr, data);
            filterRows();
            toast(`Status ${data.nama} diubah menjadi ${data.status}.`);
        }
    });

    form?.addEventListener('submit', (e) => {
        e.preventDefault();
        const fd = new FormData(form);
        const data = Object.fromEntries(fd.entries());

        if (editingRow) {
            writeRowData(editingRow, data);
            toast(`Data ${data.nama} diperbarui.`);
        } else {
            const tr = document.createElement('tr');
            tr.setAttribute('data-row', '');
            writeRowData(tr, data);
            tbody?.prepend(tr);
            toast(`Petani ${data.nama} ditambahkan.`);
        }
        filterRows();
        closeModals();
    });

    document.querySelectorAll('[data-ptn-close]').forEach((btn) => btn.addEventListener('click', closeModals));
    [formModal, detailModal].forEach((m) => m?.addEventListener('click', (e) => {
        if (e.target === m) closeModals();
    }));

    searchEl?.addEventListener('input', filterRows);
    blokEl?.addEventListener('change', filterRows);
    statusEl?.addEventListener('change', filterRows);
    resetEl?.addEventListener('click', () => {
        if (searchEl) searchEl.value = '';
        if (blokEl) blokEl.value = 'all';
        if (statusEl) statusEl.value = 'all';
        filterRows();
        toast('Filter data petani direset.');
    });

    exportEl?.addEventListener('click', () => {
        const rows = Array.from(tbody?.querySelectorAll('tr[data-row]') || []).filter((r) => !r.hidden);
        const lines = ['Kode,Nama,NIK,HP,Blok,Luas (ha),Piutang,Status'];
        rows.forEach((r) => {
            const d = readRowData(r);
            lines.push([d.kode, d.nama, d.nik, d.hp, d.blok, d.luas, d.piutang, d.status].map((v) => `"${String(v).replaceAll('"', '""')}"`).join(','));
        });
        const blob = new Blob([lines.join('\n')], { type: 'text/csv;charset=utf-8;' });
        const url = URL.createObjectURL(blob);
        const a = document.createElement('a');
        a.href = url;
        a.download = 'data-petani-siperon.csv';
        a.click();
        URL.revokeObjectURL(url);
        toast('CSV data petani diunduh.');
    });
})();