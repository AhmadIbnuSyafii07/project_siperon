(() => {
    const app = document.querySelector('[data-cicilan-manual]');
    if (!app) return;

    const toast = (msg) => window.opToast?.(msg);
    const tbody = document.getElementById('cmTbody');
    const search = document.getElementById('cmSearch');
    const globalSearch = document.getElementById('opGlobalSearch');
    const modal = document.getElementById('cmModal');
    const form = document.getElementById('cmForm');
    const csrf = document.querySelector('meta[name="csrf-token"]')?.content || '';
    const storeUrl = app.dataset.storeUrl || '';

    const fmtRp = (n) => 'Rp' + Math.round(Number(n || 0)).toLocaleString('id-ID');

    const recalcKpis = () => {
        const rows = Array.from(tbody?.querySelectorAll('tr[data-row]') || []);
        let sum = 0, rem = 0;
        const seen = new Map();
        rows.forEach((tr) => {
            sum += Number(tr.dataset.nominal || 0);
            const code = tr.dataset.pinjaman;
            if (!seen.has(code)) seen.set(code, Number(tr.dataset.sisa || 0));
        });
        seen.forEach((val) => { rem += val; });
        const elSum = document.getElementById('cmKpiSum');
        const elCount = document.getElementById('cmKpiCount');
        const elRem = document.getElementById('cmKpiRem');
        if (elSum) elSum.textContent = fmtRp(sum);
        if (elCount) elCount.textContent = String(rows.length);
        if (elRem) elRem.textContent = fmtRp(rem);
    };

    const applyFilter = () => {
        const q = (search?.value || globalSearch?.value || '').trim().toLowerCase();
        tbody?.querySelectorAll('tr[data-row]').forEach((tr) => {
            tr.hidden = Boolean(q && !tr.textContent.toLowerCase().includes(q));
        });
        recalcKpis();
    };

    search?.addEventListener('input', applyFilter);
    globalSearch?.addEventListener('input', applyFilter);

    document.getElementById('cmOpenCreate')?.addEventListener('click', () => {
        modal?.classList.add('is-open');
    });

    form?.addEventListener('submit', async (e) => {
        e.preventDefault();
        const select = document.getElementById('cmPinjaman');
        const pinjamanKode = select?.value || 'PJM-102';
        const optText = select?.selectedOptions?.[0]?.textContent || '';
        const petani = (optText.split('·')[1] || 'Petani').split('(')[0].trim();
        const sisaSebelum = Number(select?.selectedOptions?.[0]?.dataset.sisa || 0);
        const nominal = Math.max(1000, Number(document.getElementById('cmNominal')?.value || 0));
        const metode = document.getElementById('cmMetode')?.value || 'tunai';

        let record = {
            kode: `CCL-0${(tbody?.querySelectorAll('tr[data-row]').length || 0) + 1}`,
            jam: 'Baru',
            inisial: petani.split(/\s+/).slice(0, 2).map((s) => s[0]?.toUpperCase() || '').join('') || 'PT',
            petani,
            pinjaman_kode: pinjamanKode,
            nominal,
            sisa_sesudah: Math.max(0, sisaSebelum - nominal),
            metode,
        };

        try {
            const res = await fetch(storeUrl, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrf, Accept: 'application/json' },
                body: JSON.stringify({ pinjaman_kode: pinjamanKode, nominal, metode }),
            });
            if (res.ok) {
                const json = await res.json();
                if (json.item) record = json.item;
            }
        } catch {}

        const tr = document.createElement('tr');
        tr.setAttribute('data-row', '');
        Object.assign(tr.dataset, {
            kode: record.kode,
            jam: record.jam,
            inisial: record.inisial,
            petani: record.petani,
            pinjaman: record.pinjaman_kode,
            nominal: record.nominal,
            sisa: record.sisa_sesudah,
            metode: record.metode,
        });
        tr.innerHTML = `
            <td><strong>${record.kode}</strong><small>${record.jam}</small></td>
            <td><span class="pc-avatar">${record.inisial}</span> <b>${record.petani}</b></td>
            <td>${record.pinjaman_kode}</td>
            <td><strong>${fmtRp(record.nominal)}</strong></td>
            <td>${fmtRp(record.sisa_sesudah)}</td>
            <td>${record.metode.charAt(0).toUpperCase() + record.metode.slice(1)}</td>
        `;
        tbody?.prepend(tr);

        if (select?.selectedOptions?.[0]) {
            select.selectedOptions[0].dataset.sisa = String(record.sisa_sesudah);
        }

        modal?.classList.remove('is-open');
        applyFilter();
        toast(`Cicilan ${record.kode} tersimpan.`);
    });

    applyFilter();
})();