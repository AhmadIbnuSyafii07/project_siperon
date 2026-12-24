(() => {
    const app = document.querySelector('[data-pembayaran-tbs]');
    if (!app) return;

    const toast = (msg) => window.opToast?.(msg);
    const tbody = document.getElementById('pbTbody');
    const search = document.getElementById('pbSearch');
    const globalSearch = document.getElementById('opGlobalSearch');
    const statusFilter = document.getElementById('pbStatusFilter');
    const modal = document.getElementById('pbModal');
    const form = document.getElementById('pbForm');
    const csrf = document.querySelector('meta[name="csrf-token"]')?.content || '';
    const payTemplate = app.dataset.payUrlTemplate || '';

    const fmtRp = (n) => 'Rp' + Math.round(Number(n || 0)).toLocaleString('id-ID');
    const fmtKg = (n) => Math.round(Number(n || 0)).toLocaleString('id-ID') + ' kg';
    let activeRow = null;

    const recalcKpis = () => {
        const rows = Array.from(tbody?.querySelectorAll('tr[data-row]') || []);
        let paid = 0, pot = 0, unpaid = 0;
        rows.forEach((tr) => {
            const st = tr.dataset.status;
            const p = Number(tr.dataset.potongan || 0);
            const b = Number(tr.dataset.bersihRp || 0);
            pot += p;
            if (st === 'lunas') paid += b;
            else unpaid += 1;
        });
        const elPaid = document.getElementById('pbKpiPaid');
        const elPot = document.getElementById('pbKpiPot');
        const elUnpaid = document.getElementById('pbKpiUnpaid');
        if (elPaid) elPaid.textContent = fmtRp(paid);
        if (elPot) elPot.textContent = fmtRp(pot);
        if (elUnpaid) elUnpaid.textContent = String(unpaid);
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

    const syncModalTotals = () => {
        if (!activeRow) return;
        const brutoRp = Number(activeRow.dataset.brutoRp || 0);
        const pot = Math.max(0, Math.min(brutoRp, Number(document.getElementById('pbPotongan')?.value || 0)));
        const bersih = Math.max(0, brutoRp - pot);
        document.getElementById('pbBrutoRp').value = fmtRp(brutoRp);
        document.getElementById('pbBersihRp').value = fmtRp(bersih);
    };

    document.getElementById('pbPotongan')?.addEventListener('input', syncModalTotals);
    search?.addEventListener('input', applyFilter);
    globalSearch?.addEventListener('input', applyFilter);
    statusFilter?.addEventListener('change', applyFilter);

    tbody?.addEventListener('click', (e) => {
        const tr = e.target.closest('tr[data-row]');
        const btn = e.target.closest('[data-action="pay"]');
        if (!tr || !btn) return;
        activeRow = tr;
        document.getElementById('pbModalTitle').textContent = `Pembayaran · ${tr.dataset.tiket}`;
        document.getElementById('pbPetani').value = `${tr.dataset.petani} (${tr.dataset.kebun})`;
        document.getElementById('pbNetto').value = fmtKg(tr.dataset.netto);
        document.getElementById('pbPotongan').value = tr.dataset.potongan || 0;
        document.getElementById('pbMetode').value = tr.dataset.metode || 'tunai';
        const isPaid = tr.dataset.status === 'lunas';
        document.getElementById('pbPotongan').readOnly = isPaid;
        document.getElementById('pbMetode').disabled = isPaid;
        document.getElementById('pbSubmitBtn').hidden = isPaid;
        syncModalTotals();
        modal?.classList.add('is-open');
    });

    form?.addEventListener('submit', async (e) => {
        e.preventDefault();
        if (!activeRow) return;
        const tiket = activeRow.dataset.tiket;
        const brutoRp = Number(activeRow.dataset.brutoRp || 0);
        const payload = {
            metode: document.getElementById('pbMetode').value,
            potongan_pinjaman: Math.max(0, Math.min(brutoRp, Number(document.getElementById('pbPotongan').value || 0))),
        };
        const endpoint = payTemplate.replace('__TIKET__', encodeURIComponent(tiket));

        let item = {
            ...activeRow.dataset,
            potongan_pinjaman: payload.potongan_pinjaman,
            bersih_rp: Math.max(0, brutoRp - payload.potongan_pinjaman),
            metode: payload.metode,
            status: 'lunas',
        };

        try {
            const res = await fetch(endpoint, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrf, Accept: 'application/json' },
                body: JSON.stringify(payload),
            });
            if (res.ok) {
                const json = await res.json();
                if (json.item) item = json.item;
            }
        } catch {}

        activeRow.dataset.potongan = String(item.potongan_pinjaman);
        activeRow.dataset.bersihRp = String(item.bersih_rp);
        activeRow.dataset.metode = item.metode;
        activeRow.dataset.status = 'lunas';

        const tds = activeRow.querySelectorAll('td');
        if (tds[4]) tds[4].textContent = fmtRp(item.potongan_pinjaman);
        if (tds[5]) tds[5].innerHTML = `<strong>${fmtRp(item.bersih_rp)}</strong>`;
        if (tds[6]) tds[6].innerHTML = `<span class="sp-badge sp-badge--selesai">Lunas (${item.metode.charAt(0).toUpperCase() + item.metode.slice(1)})</span>`;
        if (tds[7]) tds[7].innerHTML = `<button type="button" class="sp-act sp-act--forest" data-action="pay">Lihat nota</button>`;

        modal?.classList.remove('is-open');
        applyFilter();
        toast(`Pembayaran ${tiket} lunas via ${item.metode}.`);
    });

    applyFilter();
})();