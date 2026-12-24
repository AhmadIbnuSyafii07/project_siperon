(() => {
    const app = document.querySelector('[data-pencairan-pinjaman]');
    if (!app) return;

    const toast = (msg) => window.opToast?.(msg);
    const tbody = document.getElementById('pcTbody');
    const search = document.getElementById('pcSearch');
    const globalSearch = document.getElementById('opGlobalSearch');
    const statusFilter = document.getElementById('pcStatusFilter');
    const modal = document.getElementById('pcModal');
    const form = document.getElementById('pcForm');
    const csrf = document.querySelector('meta[name="csrf-token"]')?.content || '';
    const disburseTemplate = app.dataset.disburseUrlTemplate || '';

    const fmtRp = (n) => 'Rp' + Math.round(Number(n || 0)).toLocaleString('id-ID');
    let activeRow = null;

    const recalcKpis = () => {
        const rows = Array.from(tbody?.querySelectorAll('tr[data-row]') || []);
        let ready = 0, done = 0;
        rows.forEach((tr) => {
            const nom = Number(tr.dataset.nominal || 0);
            if (tr.dataset.status === 'dicairkan') done += nom;
            else ready += nom;
        });
        const elReady = document.getElementById('pcKpiReady');
        const elDone = document.getElementById('pcKpiDone');
        const elCount = document.getElementById('pcKpiCount');
        if (elReady) elReady.textContent = fmtRp(ready);
        if (elDone) elDone.textContent = fmtRp(done);
        if (elCount) elCount.textContent = String(rows.length);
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

    tbody?.addEventListener('click', (e) => {
        const tr = e.target.closest('tr[data-row]');
        const btn = e.target.closest('[data-action="cairkan"]');
        if (!tr || !btn) return;
        activeRow = tr;
        const isDone = tr.dataset.status === 'dicairkan';
        document.getElementById('pcModalTitle').textContent = `Pencairan · ${tr.dataset.kode}`;
        document.getElementById('pcPetani').value = `${tr.dataset.petani} (${tr.dataset.kebun})`;
        document.getElementById('pcNominal').value = fmtRp(tr.dataset.nominal);
        document.getElementById('pcMetode').value = tr.dataset.metode || 'transfer';
        document.getElementById('pcMetode').disabled = isDone;
        document.getElementById('pcCatatan').readOnly = isDone;
        document.getElementById('pcSubmitBtn').hidden = isDone;
        modal?.classList.add('is-open');
    });

    form?.addEventListener('submit', async (e) => {
        e.preventDefault();
        if (!activeRow) return;
        const kode = activeRow.dataset.kode;
        const payload = {
            metode: document.getElementById('pcMetode').value,
            catatan: document.getElementById('pcCatatan').value.trim(),
        };
        const endpoint = disburseTemplate.replace('__KODE__', encodeURIComponent(kode));

        try {
            await fetch(endpoint, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrf, Accept: 'application/json' },
                body: JSON.stringify(payload),
            });
        } catch {}

        activeRow.dataset.status = 'dicairkan';
        activeRow.dataset.metode = payload.metode;
        const tds = activeRow.querySelectorAll('td');
        if (tds[4]) tds[4].textContent = payload.metode.charAt(0).toUpperCase() + payload.metode.slice(1);
        if (tds[5]) tds[5].innerHTML = '<span class="pc-badge pc-badge--selesai">Dicairkan</span>';
        if (tds[6]) tds[6].innerHTML = '<button type="button" class="pc-act pc-act--forest" data-action="cairkan">Bukti cair</button>';

        modal?.classList.remove('is-open');
        applyFilter();
        toast(`Pinjaman ${kode} dicairkan via ${payload.metode}.`);
    });

    applyFilter();
})();