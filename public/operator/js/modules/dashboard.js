(() => {
    const app = document.querySelector('[data-operator-dashboard]');
    if (!app) return;

    const toast = (msg) => {
        if (typeof window.opToast === 'function') return window.opToast(msg);
    };

    if (window.Chart) {
        const lineCtx = document.getElementById('ztTonaseChart');
        if (lineCtx) {
            new window.Chart(lineCtx, {
                type: 'line',
                data: {
                    labels: ['17 Des', '18 Des', '19 Des', '20 Des', '21 Des', '22 Des', '23 Des'],
                    datasets: [{
                        data: [19.5, 22.8, 27.2, 12.1, 25.3, 21.6, 25.0],
                        borderColor: '#3A4F35',
                        backgroundColor: 'rgba(201, 158, 78, 0.22)',
                        fill: true,
                        tension: 0.18,
                        pointRadius: 4,
                        pointBackgroundColor: '#F7DC98',
                        pointBorderColor: '#3A4F35',
                        pointBorderWidth: 2,
                    }],
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { display: false } },
                    scales: { y: { min: 0, max: 30, ticks: { stepSize: 10 } } },
                },
            });
        }

        const donutCtx = document.getElementById('ztStatusDonut');
        if (donutCtx) {
            new window.Chart(donutCtx, {
                type: 'doughnut',
                data: {
                    labels: ['Selesai', 'Timbang & sortasi', 'Menunggu'],
                    datasets: [{
                        data: [6, 4, 2],
                        backgroundColor: ['#3A4F35', '#89A383', '#C99E4E'],
                        borderWidth: 0,
                    }],
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    cutout: '66%',
                    plugins: { legend: { display: false } },
                },
            });
        }
    }

    const tbody = document.getElementById('ztTbody');
    const pills = Array.from(app.querySelectorAll('.zt-pill'));
    const statusFilter = document.getElementById('ztStatusFilter');
    const tableSearch = document.getElementById('ztTableSearch');
    const globalSearch = document.getElementById('opGlobalSearch');
    let activeFilter = 'all';

    const applyFilter = () => {
        const q = (tableSearch?.value || globalSearch?.value || '').trim().toLowerCase();
        const sel = statusFilter?.value || 'all';
        let shown = 0;

        tbody?.querySelectorAll('tr[data-row]').forEach((tr) => {
            const st = tr.dataset.status || 'menunggu';
            const ok = (activeFilter === 'all' || st === activeFilter)
                && (sel === 'all' || st === sel)
                && (!q || tr.textContent.toLowerCase().includes(q));
            tr.hidden = !ok;
            if (ok) shown += 1;
        });

        const info = document.getElementById('ztTableInfo');
        if (info) info.textContent = `Menampilkan ${shown} data`;
    };

    pills.forEach((pill) => {
        pill.addEventListener('click', () => {
            activeFilter = pill.dataset.filter || 'all';
            pills.forEach((p) => p.classList.toggle('is-active', p === pill));
            applyFilter();
        });
    });

    statusFilter?.addEventListener('change', applyFilter);
    tableSearch?.addEventListener('input', applyFilter);
    globalSearch?.addEventListener('input', applyFilter);

    const formModal = document.getElementById('ztFormModal');
    const formTitle = document.getElementById('ztFormTitle');
    const crudForm = document.getElementById('ztCrudForm');
    const detailModal = document.getElementById('ztDetailModal');
    const detailBody = document.getElementById('ztDetailBody');
    let editingRow = null;

    const openForm = (mode, tr = null) => {
        editingRow = mode === 'edit' ? tr : null;
        crudForm?.reset();
        if (formTitle) {
            formTitle.textContent = editingRow ? `Edit ${tr.dataset.tiket}` : 'Input Timbangan TBS';
        }
        if (editingRow && crudForm) {
            crudForm.elements.tiket.value = tr.dataset.tiket || '';
            crudForm.elements.petani.value = tr.dataset.petani || '';
            crudForm.elements.bruto.value = tr.dataset.bruto || 0;
            crudForm.elements.tara.value = tr.dataset.tara || 0;
            crudForm.elements.sortasi.value = tr.dataset.sortasi || 0;
            crudForm.elements.status.value = tr.dataset.status || 'menunggu';
        } else if (crudForm) {
            const count = tbody?.querySelectorAll('tr[data-row]').length || 0;
            crudForm.elements.tiket.value = `TKT-0${count + 1}`;
        }
        formModal?.classList.add('is-open');
    };

    document.querySelectorAll('[data-open-modal="create"]').forEach((btn) => {
        btn.addEventListener('click', () => openForm('create'));
    });

    tbody?.addEventListener('click', (e) => {
        const tr = e.target.closest('tr[data-row]');
        const btn = e.target.closest('[data-action]');
        if (!tr || !btn) return;
        const act = btn.dataset.action;

        if (act === 'edit') return openForm('edit', tr);
        if (act === 'detail' && detailBody) {
            const netto = Math.max(0, Number(tr.dataset.bruto || 0) - Number(tr.dataset.tara || 0));
            detailBody.innerHTML = `
                <dt>Tiket</dt><dd>${tr.dataset.tiket} (${tr.dataset.jam || '-'})</dd>
                <dt>Petani</dt><dd>${tr.dataset.petani}</dd>
                <dt>Netto</dt><dd>${netto.toLocaleString('id-ID')} kg</dd>
                <dt>Sortasi</dt><dd>${tr.dataset.sortasi || 0}%</dd>
                <dt>Hasil</dt><dd>Rp${Number(tr.dataset.bersih || 0).toLocaleString('id-ID')}</dd>
            `;
            detailModal?.classList.add('is-open');
        } else if (act === 'print') {
            toast(`Nota ${tr.dataset.tiket} disiapkan.`);
        } else if (act === 'sort') {
            tr.dataset.status = 'diproses';
            toast(`Sortasi ${tr.dataset.tiket} dibuka.`);
        } else if (act === 'pay') {
            tr.dataset.status = 'selesai';
            toast(`Pembayaran ${tr.dataset.tiket} ditandai selesai.`);
        }
    });

    crudForm?.addEventListener('submit', (e) => {
        e.preventDefault();
        const fd = new FormData(crudForm);
        const bruto = Number(fd.get('bruto') || 0);
        const tara = Number(fd.get('tara') || 0);
        const netto = Math.max(0, bruto - tara);
        const sortasi = Number(fd.get('sortasi') || 0);
        const petani = String(fd.get('petani') || 'Petani').trim() || 'Petani';
        const inisial = petani.split(/\s+/).slice(0, 2).map((s) => s[0]?.toUpperCase() || '').join('') || 'PT';
        const status = String(fd.get('status') || 'menunggu');
        const tiket = String(fd.get('tiket') || 'TKT-NEW').trim();

        const tr = editingRow || document.createElement('tr');
        tr.setAttribute('data-row', '');
        Object.assign(tr.dataset, {
            tiket,
            jam: 'Baru',
            inisial,
            petani,
            bruto,
            tara,
            sortasi,
            status,
            bersih: Math.round(netto * (1 - sortasi / 100) * 2500),
        });

        tr.innerHTML = `
            <td><strong>${tiket}</strong><small>Baru</small></td>
            <td><span class="zt-avatar">${inisial}</span> <b>${petani}</b></td>
            <td>${netto.toLocaleString('id-ID')} kg</td>
            <td>
                <span class="zt-badge zt-badge--${status}">${status.charAt(0).toUpperCase() + status.slice(1)}</span>
                <button type="button" class="zt-act zt-act--gold" data-action="edit">Edit</button>
                <button type="button" class="zt-act zt-act--forest" data-action="detail">Detail</button>
            </td>
        `;

        if (!editingRow) tbody?.prepend(tr);
        formModal?.classList.remove('is-open');
        applyFilter();
        toast(`Data ${tiket} tersimpan.`);
    });

    document.querySelectorAll('[data-soon-toast]').forEach((el) => {
        el.addEventListener('click', () => toast(el.dataset.soonToast || 'Modul belum diaktifkan.'));
    });

    applyFilter();
})();