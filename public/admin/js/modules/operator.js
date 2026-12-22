(() => {
    const root = document.querySelector('[data-operator-app]');
    if (!root) return;

    const tbody = root.querySelector('[data-opr-tbody]');
    const search = root.querySelector('[data-opr-search]');
    const shiftFilter = root.querySelector('[data-opr-shift]');
    const resetBtn = root.querySelector('[data-opr-reset]');
    const modal = document.getElementById('oprModal');
    const form = document.getElementById('oprForm');
    const toastWrap = document.getElementById('oprToastWrap');
    let editRow = null;

    const toast = (msg) => {
        if (!toastWrap) return;
        const el = document.createElement('div');
        el.className = 'opr-toast';
        el.textContent = msg;
        toastWrap.appendChild(el);
        setTimeout(() => el.remove(), 2800);
    };

    const updateKpi = () => {
        const rows = Array.from(tbody?.querySelectorAll('tr[data-row]') || []);
        const aktif = rows.filter((r) => r.dataset.status === 'aktif').length;
        const elTotal = document.getElementById('oprKpiTotal');
        const elAktif = document.getElementById('oprKpiAktif');
        if (elTotal) elTotal.textContent = String(rows.length);
        if (elAktif) elAktif.textContent = String(aktif);
    };

    const filterRows = () => {
        const q = (search?.value || '').trim().toLowerCase();
        const sh = shiftFilter?.value || 'all';
        let shown = 0;
        tbody?.querySelectorAll('tr[data-row]').forEach((tr) => {
            const ok = (!q || tr.textContent.toLowerCase().includes(q)) && (sh === 'all' || tr.dataset.shift === sh);
            tr.hidden = !ok;
            if (ok) shown += 1;
        });
        const empty = root.querySelector('[data-opr-empty]');
        if (empty) empty.hidden = shown > 0;
    };

    const openModal = (tr = null) => {
        editRow = tr;
        form?.reset();
        if (tr && form) {
            form.elements.nama.value = tr.dataset.nama || '';
            form.elements.email.value = tr.dataset.email || '';
            form.elements.shift.value = tr.dataset.shift || 'Pagi';
            form.elements.status.value = tr.dataset.status || 'aktif';
        }
        modal?.classList.add('is-open');
    };

    const closeModal = () => modal?.classList.remove('is-open');

    const paintRow = (tr, d) => {
        Object.assign(tr.dataset, d);
        tr.innerHTML = `
            <td><strong>${d.nama}</strong><div style="font-size:11px;color:var(--opr-muted)">${d.email}</div></td>
            <td>Shift ${d.shift}</td>
            <td><span class="opr-badge opr-badge--${d.status}">${d.status === 'aktif' ? 'Aktif' : 'Nonaktif'}</span></td>
            <td style="display:flex;gap:6px;flex-wrap:wrap">
                <button type="button" class="opr-btn" data-opr-edit>Edit</button>
                <button type="button" class="opr-btn" data-opr-toggle>${d.status === 'aktif' ? 'Nonaktifkan' : 'Aktifkan'}</button>
            </td>
        `;
    };

    root.querySelector('[data-opr-add]')?.addEventListener('click', () => openModal(null));
    tbody?.addEventListener('click', (e) => {
        const tr = e.target.closest('tr[data-row]');
        if (!tr) return;
        if (e.target.closest('[data-opr-edit]')) openModal(tr);
        if (e.target.closest('[data-opr-toggle]')) {
            const next = tr.dataset.status === 'aktif' ? 'nonaktif' : 'aktif';
            paintRow(tr, { ...tr.dataset, status: next });
            updateKpi();
            filterRows();
            toast(`Status ${tr.dataset.nama} diubah ke ${next}.`);
        }
    });

    form?.addEventListener('submit', (e) => {
        e.preventDefault();
        const d = Object.fromEntries(new FormData(form).entries());
        if (editRow) {
            paintRow(editRow, d);
            toast(`Operator ${d.nama} diperbarui.`);
        } else {
            const tr = document.createElement('tr');
            tr.setAttribute('data-row', '');
            paintRow(tr, d);
            tbody?.prepend(tr);
            toast(`Operator ${d.nama} ditambahkan.`);
        }
        updateKpi();
        filterRows();
        closeModal();
    });

    document.querySelectorAll('[data-opr-close]').forEach((b) => b.addEventListener('click', closeModal));
    modal?.addEventListener('click', (e) => { if (e.target === modal) closeModal(); });
    document.addEventListener('keydown', (e) => { if (e.key === 'Escape') closeModal(); });
    search?.addEventListener('input', filterRows);
    shiftFilter?.addEventListener('change', filterRows);
    resetBtn?.addEventListener('click', () => { if (search) search.value = ''; if (shiftFilter) shiftFilter.value = 'all'; filterRows(); });
    updateKpi();
})();