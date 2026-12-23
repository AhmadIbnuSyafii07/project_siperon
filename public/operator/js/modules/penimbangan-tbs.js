(() => {
    const app = document.querySelector('[data-penimbangan-tbs]');
    if (!app) return;

    const toast = (msg) => {
        if (typeof window.opToast === 'function') return window.opToast(msg);
    };

    const tbody = document.getElementById('ptTbody');
    const searchInput = document.getElementById('ptSearch');
    const globalSearch = document.getElementById('opGlobalSearch');
    const filterSelect = document.getElementById('ptFilter');
    const infoEl = document.getElementById('ptInfo');

    const fmt = (n) => Math.max(0, Math.round(Number(n || 0))).toLocaleString('id-ID');

    const applyFilter = () => {
        const q = (searchInput?.value || globalSearch?.value || '').trim().toLowerCase();
        const blok = filterSelect?.value || 'all';
        let shown = 0;

        tbody?.querySelectorAll('tr[data-row]').forEach((tr) => {
            const ok = (blok === 'all' || tr.dataset.kebun === blok)
                && (!q || tr.textContent.toLowerCase().includes(q));
            tr.hidden = !ok;
            if (ok) shown += 1;
        });

        if (infoEl) infoEl.textContent = `Menampilkan ${shown} data`;
    };

    searchInput?.addEventListener('input', applyFilter);
    globalSearch?.addEventListener('input', applyFilter);
    filterSelect?.addEventListener('change', applyFilter);

    const formModal = document.getElementById('ptFormModal');
    const formTitle = document.getElementById('ptModalTitle');
    const form = document.getElementById('ptForm');
    const petaniSelect = document.getElementById('ptPetani');
    const kebunSelect = document.getElementById('ptKebun');
    const brutoInput = document.getElementById('ptBruto');
    const taraInput = document.getElementById('ptTara');
    const nettoPreview = document.getElementById('ptNettoPreview');
    const detailModal = document.getElementById('ptDetailModal');
    const detailTitle = document.getElementById('ptDetailTitle');
    const detailBody = document.getElementById('ptDetailBody');

    const storeUrl = app.dataset.storeUrl || '';
    const itemUrlTemplate = app.dataset.itemUrlTemplate || '';
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content || '';

    let editingRow = null;

    const syncNetto = () => {
        const netto = Math.max(0, Number(brutoInput?.value || 0) - Number(taraInput?.value || 0));
        if (nettoPreview) nettoPreview.value = `${fmt(netto)} kg`;
    };

    brutoInput?.addEventListener('input', syncNetto);
    taraInput?.addEventListener('input', syncNetto);

    const openCreate = () => {
        editingRow = null;
        if (formTitle) formTitle.textContent = 'Tambah timbangan';
        if (petaniSelect) petaniSelect.value = 'Joko Pranowo';
        if (kebunSelect) kebunSelect.value = 'Blok C';
        if (brutoInput) brutoInput.value = '2450';
        if (taraInput) taraInput.value = '950';
        syncNetto();
        formModal?.classList.add('is-open');
    };

    const openEdit = (tr) => {
        editingRow = tr;
        if (formTitle) formTitle.textContent = `Edit timbangan · ${tr.dataset.tiket}`;
        if (petaniSelect) petaniSelect.value = tr.dataset.petani || 'Siti Aminah';
        if (kebunSelect) kebunSelect.value = tr.dataset.kebun || 'Blok B';
        if (brutoInput) brutoInput.value = tr.dataset.bruto || '0';
        if (taraInput) taraInput.value = tr.dataset.tara || '0';
        syncNetto();
        formModal?.classList.add('is-open');
    };

    document.getElementById('ptOpenCreate')?.addEventListener('click', openCreate);

    const renderRow = (tr, item) => {
        const netto = Math.max(0, Number(item.bruto || 0) - Number(item.tara || 0));
        const inisial = item.inisial || String(item.petani || 'PT').split(/\s+/).slice(0, 2).map((s) => s[0]?.toUpperCase() || '').join('');
        tr.setAttribute('data-row', '');
        Object.assign(tr.dataset, {
            tiket: item.tiket,
            jam: item.jam || 'Baru',
            inisial,
            petani: item.petani,
            kebun: item.kebun,
            bruto: item.bruto,
            tara: item.tara,
            netto,
            canEdit: item.can_edit === false ? '0' : '1',
            canDelete: item.can_delete === false ? '0' : '1',
        });

        tr.innerHTML = `
            <td><strong>${item.tiket}</strong><small>${item.jam || 'Baru'}</small></td>
            <td><span class="pt-avatar">${inisial}</span> <b>${item.petani}</b></td>
            <td>${fmt(item.bruto)}</td>
            <td>${fmt(item.tara)}</td>
            <td>${fmt(netto)} kg</td>
            <td>
                <button type="button" class="pt-act pt-act--forest" data-action="detail">Detail</button>
                ${tr.dataset.canEdit === '1' ? '<button type="button" class="pt-act pt-act--gold" data-action="edit">Edit</button>' : ''}
                ${tr.dataset.canDelete === '1' ? '<button type="button" class="pt-act pt-act--danger" data-action="delete">Hapus</button>' : ''}
            </td>
        `;
    };

    tbody?.addEventListener('click', async (e) => {
        const tr = e.target.closest('tr[data-row]');
        const btn = e.target.closest('[data-action]');
        if (!tr || !btn) return;
        const act = btn.dataset.action;

        if (act === 'detail' && detailBody) {
            if (detailTitle) detailTitle.textContent = `Detail timbangan · ${tr.dataset.tiket}`;
            detailBody.innerHTML = `
                <dt>Tiket</dt><dd>${tr.dataset.tiket} (${tr.dataset.jam})</dd>
                <dt>Petani</dt><dd>${tr.dataset.petani}</dd>
                <dt>Kebun</dt><dd>${tr.dataset.kebun}</dd>
                <dt>Bruto</dt><dd>${fmt(tr.dataset.bruto)} kg</dd>
                <dt>Tara</dt><dd>${fmt(tr.dataset.tara)} kg</dd>
                <dt>Netto</dt><dd>${fmt(tr.dataset.netto)} kg</dd>
            `;
            detailModal?.classList.add('is-open');
        }

        if (act === 'edit') openEdit(tr);

        if (act === 'delete') {
            const tiket = tr.dataset.tiket;
            const endpoint = itemUrlTemplate.replace('__TIKET__', encodeURIComponent(tiket));
            try {
                await fetch(endpoint, {
                    method: 'DELETE',
                    headers: { 'X-CSRF-TOKEN': csrfToken, Accept: 'application/json' },
                });
            } catch {}
            tr.remove();
            applyFilter();
            toast(`Timbangan ${tiket} dihapus.`);
        }
    });

    form?.addEventListener('submit', async (e) => {
        e.preventDefault();
        const payload = {
            petani: petaniSelect?.value || 'Joko Pranowo',
            kebun: kebunSelect?.value || 'Blok C',
            bruto: Number(brutoInput?.value || 0),
            tara: Number(taraInput?.value || 0),
        };

        const isEdit = Boolean(editingRow);
        const tiket = isEdit ? editingRow.dataset.tiket : `TKT-0${(tbody?.querySelectorAll('tr[data-row]').length || 0) + 1}`;
        const endpoint = isEdit ? itemUrlTemplate.replace('__TIKET__', encodeURIComponent(tiket)) : storeUrl;

        let record = { ...payload, tiket, jam: 'Baru', can_edit: true, can_delete: true };
        try {
            const res = await fetch(endpoint, {
                method: isEdit ? 'PUT' : 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                    Accept: 'application/json',
                },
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

        formModal?.classList.remove('is-open');
        applyFilter();
        toast(isEdit ? `Timbangan ${record.tiket} diperbarui.` : `Timbangan ${record.tiket} ditambahkan.`);
    });

    applyFilter();
})();