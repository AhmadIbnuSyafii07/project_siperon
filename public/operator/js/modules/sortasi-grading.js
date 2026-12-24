(() => {
    const app = document.querySelector('[data-sortasi-grading]');
    if (!app) return;

    const toast = (msg) => window.opToast?.(msg);
    const tbody = document.getElementById('sgTbody');
    const search = document.getElementById('sgSearch');
    const globalSearch = document.getElementById('opGlobalSearch');
    const gradeFilter = document.getElementById('sgGradeFilter');
    const modal = document.getElementById('sgModal');
    const form = document.getElementById('sgForm');
    const csrf = document.querySelector('meta[name="csrf-token"]')?.content || '';
    const storeUrl = app.dataset.storeUrl || '';
    const updateTemplate = app.dataset.updateUrlTemplate || '';

    const fmt = (n) => Math.round(Number(n || 0)).toLocaleString('id-ID');
    let editingRow = null;

    const recalcKpis = () => {
        const rows = Array.from(tbody?.querySelectorAll('tr[data-row]') || []);
        const total = rows.length;
        const sumSort = rows.reduce((acc, tr) => acc + Number(tr.dataset.sortasi || 0), 0);
        const sumNetto = rows.reduce((acc, tr) => acc + Number(tr.dataset.nettoAkhir || 0), 0);
        const elTotal = document.getElementById('sgKpiTotal');
        const elAvg = document.getElementById('sgKpiAvg');
        const elNetto = document.getElementById('sgKpiNetto');
        if (elTotal) elTotal.textContent = String(total);
        if (elAvg) elAvg.textContent = `${(total ? sumSort / total : 0).toFixed(1).replace('.', ',')}%`;
        if (elNetto) elNetto.textContent = `${fmt(sumNetto)} kg`;
    };

    const applyFilter = () => {
        const q = (search?.value || globalSearch?.value || '').trim().toLowerCase();
        const g = gradeFilter?.value || 'all';
        tbody?.querySelectorAll('tr[data-row]').forEach((tr) => {
            const ok = (g === 'all' || tr.dataset.grade === g)
                && (!q || tr.textContent.toLowerCase().includes(q));
            tr.hidden = !ok;
        });
        recalcKpis();
    };

    const syncPreview = () => {
        const awal = Number(document.getElementById('sgNettoAwal')?.value || 0);
        const pct = Number(document.getElementById('sgSortasi')?.value || 0);
        const out = document.getElementById('sgNettoAkhir');
        if (out) out.value = `${fmt(awal * (1 - pct / 100))} kg`;
    };

    document.getElementById('sgNettoAwal')?.addEventListener('input', syncPreview);
    document.getElementById('sgSortasi')?.addEventListener('input', syncPreview);
    search?.addEventListener('input', applyFilter);
    globalSearch?.addEventListener('input', applyFilter);
    gradeFilter?.addEventListener('change', applyFilter);

    const openModal = (mode, tr = null) => {
        editingRow = mode === 'edit' ? tr : null;
        document.getElementById('sgModalTitle').textContent = editingRow
            ? `Grading · ${tr.dataset.tiket}`
            : 'Input sortasi & grading';
        document.getElementById('sgTiket').value = editingRow ? tr.dataset.tiket : `TKT-0${(tbody?.querySelectorAll('tr[data-row]').length || 0) + 1}`;
        document.getElementById('sgTiket').readOnly = Boolean(editingRow);
        document.getElementById('sgPetani').value = editingRow ? tr.dataset.petani : '';
        document.getElementById('sgPetani').readOnly = Boolean(editingRow);
        document.getElementById('sgKebun').value = editingRow ? tr.dataset.kebun : 'Blok A';
        document.getElementById('sgNettoAwal').value = editingRow ? tr.dataset.nettoAwal : 1500;
        document.getElementById('sgNettoAwal').readOnly = Boolean(editingRow);
        document.getElementById('sgGrade').value = editingRow ? tr.dataset.grade : 'A';
        document.getElementById('sgSortasi').value = editingRow ? tr.dataset.sortasi : 2;
        document.getElementById('sgStatus').value = editingRow ? tr.dataset.status : 'selesai';
        syncPreview();
        modal?.classList.add('is-open');
    };

    document.getElementById('sgOpenCreate')?.addEventListener('click', () => openModal('create'));
    tbody?.addEventListener('click', (e) => {
        const tr = e.target.closest('tr[data-row]');
        const btn = e.target.closest('[data-action="edit"]');
        if (tr && btn) openModal('edit', tr);
    });

    const renderRow = (tr, item) => {
        const inisial = item.inisial || String(item.petani || 'PT').split(/\s+/).slice(0, 2).map((s) => s[0]?.toUpperCase() || '').join('');
        tr.setAttribute('data-row', '');
        Object.assign(tr.dataset, {
            tiket: item.tiket,
            jam: item.jam || 'Baru',
            inisial,
            petani: item.petani,
            kebun: item.kebun,
            nettoAwal: item.netto_awal,
            grade: item.grade,
            sortasi: item.sortasi_persen,
            nettoAkhir: item.netto_akhir,
            status: item.status,
        });
        tr.innerHTML = `
            <td><strong>${item.tiket}</strong><small>${item.jam || 'Baru'}</small></td>
            <td><span class="sp-avatar">${inisial}</span> <b>${item.petani}</b></td>
            <td>${fmt(item.netto_awal)} kg</td>
            <td><span class="sp-grade sp-grade--${item.grade}">${item.grade}</span></td>
            <td>${Number(item.sortasi_persen).toFixed(1).replace('.', ',')}%</td>
            <td><strong>${fmt(item.netto_akhir)} kg</strong></td>
            <td><span class="sp-badge sp-badge--${item.status}">${item.status.charAt(0).toUpperCase() + item.status.slice(1)}</span></td>
            <td><button type="button" class="sp-act sp-act--gold" data-action="edit">Grading</button></td>
        `;
    };

    form?.addEventListener('submit', async (e) => {
        e.preventDefault();
        const isEdit = Boolean(editingRow);
        const tiket = document.getElementById('sgTiket').value.trim();
        const nettoAwal = Number(document.getElementById('sgNettoAwal').value || 0);
        const sortasi = Number(document.getElementById('sgSortasi').value || 0);
        const payload = isEdit
            ? {
                grade: document.getElementById('sgGrade').value,
                sortasi_persen: sortasi,
                status: document.getElementById('sgStatus').value,
            }
            : {
                tiket,
                petani: document.getElementById('sgPetani').value.trim(),
                kebun: document.getElementById('sgKebun').value.trim(),
                netto_awal: nettoAwal,
                grade: document.getElementById('sgGrade').value,
                sortasi_persen: sortasi,
            };

        const endpoint = isEdit ? updateTemplate.replace('__TIKET__', encodeURIComponent(tiket)) : storeUrl;
        let record = {
            tiket,
            jam: 'Baru',
            petani: editingRow ? editingRow.dataset.petani : payload.petani,
            kebun: editingRow ? editingRow.dataset.kebun : payload.kebun,
            netto_awal: editingRow ? Number(editingRow.dataset.nettoAwal) : nettoAwal,
            grade: payload.grade,
            sortasi_persen: sortasi,
            netto_akhir: Math.round((editingRow ? Number(editingRow.dataset.nettoAwal) : nettoAwal) * (1 - sortasi / 100)),
            status: payload.status || 'selesai',
        };

        try {
            const res = await fetch(endpoint, {
                method: isEdit ? 'PATCH' : 'POST',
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
        toast(`Grading ${record.tiket} tersimpan.`);
    });

    applyFilter();
})();