(() => {
    const app = document.querySelector('[data-data-petani]');
    if (!app) return;

    const toast = (msg) => window.opToast?.(msg);
    const tbody = document.getElementById('dpTbody');
    const search = document.getElementById('dpSearch');
    const globalSearch = document.getElementById('opGlobalSearch');
    const statusFilter = document.getElementById('dpStatusFilter');
    const modal = document.getElementById('dpModal');
    const form = document.getElementById('dpForm');
    const csrf = document.querySelector('meta[name="csrf-token"]')?.content || '';
    const storeUrl = app.dataset.storeUrl || '';
    const updateTemplate = app.dataset.updateUrlTemplate || '';

    const fmtRp = (n) => 'Rp' + Math.round(Number(n || 0)).toLocaleString('id-ID');
    let editingRow = null;

    const recalcKpis = () => {
        const rows = Array.from(tbody?.querySelectorAll('tr[data-row]') || []);
        let active = 0, area = 0, loan = 0;
        rows.forEach((tr) => {
            if (tr.dataset.status === 'aktif') active += 1;
            area += Number(tr.dataset.luas || 0);
            loan += Number(tr.dataset.pinjaman || 0);
        });
        const elActive = document.getElementById('dpKpiActive');
        const elArea = document.getElementById('dpKpiArea');
        const elLoan = document.getElementById('dpKpiLoan');
        if (elActive) elActive.textContent = String(active);
        if (elArea) elArea.textContent = `${area.toFixed(1).replace('.', ',')} ha`;
        if (elLoan) elLoan.textContent = fmtRp(loan);
    };

    const applyFilter = () => {
        const q = (search?.value || globalSearch?.value || '').trim().toLowerCase();
        const st = statusFilter?.value || 'all';
        tbody?.querySelectorAll('tr[data-row]').forEach((tr) => {
            const ok = (st === 'all' || tr.dataset.status === st)
                && (!q || tr.textContent.toLowerCase().includes(q));
            tr.hidden = !ok;
        });
        recalcKpis();
    };

    search?.addEventListener('input', applyFilter);
    globalSearch?.addEventListener('input', applyFilter);
    statusFilter?.addEventListener('change', applyFilter);

    const openModal = (mode, tr = null) => {
        editingRow = mode === 'edit' ? tr : null;
        document.getElementById('dpModalTitle').textContent = editingRow ? `Edit petani · ${tr.dataset.kode}` : 'Tambah petani';
        document.getElementById('dpNama').value = editingRow ? tr.dataset.nama : '';
        document.getElementById('dpTelepon').value = editingRow ? tr.dataset.telepon : '';
        document.getElementById('dpKebun').value = editingRow ? tr.dataset.kebun : 'Blok A';
        document.getElementById('dpLuas').value = editingRow ? tr.dataset.luas : '2.0';
        document.getElementById('dpStatus').value = editingRow ? tr.dataset.status : 'aktif';
        modal?.classList.add('is-open');
    };

    document.getElementById('dpOpenCreate')?.addEventListener('click', () => openModal('create'));
    tbody?.addEventListener('click', (e) => {
        const tr = e.target.closest('tr[data-row]');
        const btn = e.target.closest('[data-action="edit"]');
        if (tr && btn) openModal('edit', tr);
    });

    const renderRow = (tr, item) => {
        const inisial = item.inisial || String(item.nama || 'PT').split(/\s+/).slice(0, 2).map((s) => s[0]?.toUpperCase() || '').join('');
        tr.setAttribute('data-row', '');
        Object.assign(tr.dataset, {
            kode: item.kode,
            inisial,
            nama: item.nama,
            telepon: item.telepon,
            kebun: item.kebun,
            luas: item.luas_ha,
            pinjaman: item.sisa_pinjaman || 0,
            status: item.status,
        });
        tr.innerHTML = `
            <td><strong>${item.kode}</strong></td>
            <td><span class="pr-avatar">${inisial}</span> <b>${item.nama}</b></td>
            <td>${item.telepon}</td>
            <td>${item.kebun} (${Number(item.luas_ha).toFixed(1).replace('.', ',')} ha)</td>
            <td>${fmtRp(item.sisa_pinjaman || 0)}</td>
            <td><span class="pr-badge pr-badge--${item.status === 'aktif' ? 'selesai' : 'menunggu'}">${item.status.charAt(0).toUpperCase() + item.status.slice(1)}</span></td>
            <td><button type="button" class="pr-act pr-act--gold" data-action="edit">Edit</button></td>
        `;
    };

    form?.addEventListener('submit', async (e) => {
        e.preventDefault();
        const isEdit = Boolean(editingRow);
        const kode = isEdit ? editingRow.dataset.kode : `PTN-0${(tbody?.querySelectorAll('tr[data-row]').length || 0) + 1}`;
        const payload = {
            nama: document.getElementById('dpNama').value.trim(),
            telepon: document.getElementById('dpTelepon').value.trim(),
            kebun: document.getElementById('dpKebun').value.trim(),
            luas_ha: Number(document.getElementById('dpLuas').value || 1),
            status: document.getElementById('dpStatus').value,
        };
        const endpoint = isEdit ? updateTemplate.replace('__KODE__', encodeURIComponent(kode)) : storeUrl;

        let record = { ...payload, kode, sisa_pinjaman: isEdit ? Number(editingRow.dataset.pinjaman || 0) : 0 };
        try {
            const res = await fetch(endpoint, {
                method: isEdit ? 'PUT' : 'POST',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrf, Accept: 'application/json' },
                body: JSON.stringify(payload),
            });
            if (res.ok) {
                const json = await res.json();
                if (json.item) record = json.item;
            }
        } catch {}

        const tr = editingRow || document.createElement('tr');
        renderRow(tr, record);
        if (!isEdit) tbody?.prepend(tr);
        modal?.classList.remove('is-open');
        applyFilter();
        toast(isEdit ? `Data ${record.nama} diperbarui.` : `Petani ${record.nama} ditambahkan.`);
    });

    applyFilter();
})();