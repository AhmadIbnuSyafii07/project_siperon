(() => {
    const root = document.querySelector('[data-pinjaman-app]');
    if (!root) return;

    const tbody = root.querySelector('[data-pjm-tbody]');
    const searchEl = root.querySelector('[data-pjm-search]');
    const statusEl = root.querySelector('[data-pjm-status]');
    const resetEl = root.querySelector('[data-pjm-reset]');
    const toastWrap = document.getElementById('pjmToastWrap');

    const detailModal = document.getElementById('pjmDetailModal');
    const detailBody = document.getElementById('pjmDetailBody');
    const rejectModal = document.getElementById('pjmRejectModal');
    const rejectForm = document.getElementById('pjmRejectForm');
    const rejectTargetLabel = document.getElementById('pjmRejectTarget');

    const kpiMenunggu = document.getElementById('pjmKpiMenunggu');
    const kpiDisetujui = document.getElementById('pjmKpiDisetujui');
    const kpiNominal = document.getElementById('pjmKpiNominal');

    let activeRow = null;

    const formatRupiah = (n) => 'Rp' + Number(n || 0).toLocaleString('id-ID');

    const toast = (msg) => {
        if (!toastWrap) return;
        const el = document.createElement('div');
        el.className = 'pjm-toast';
        el.textContent = msg;
        toastWrap.appendChild(el);
        setTimeout(() => el.remove(), 3000);
    };

    const recalcKpi = () => {
        const rows = Array.from(tbody?.querySelectorAll('tr[data-row]') || []);
        const menunggu = rows.filter((r) => r.dataset.status === 'menunggu');
        const disetujui = rows.filter((r) => r.dataset.status === 'disetujui');
        const totalPending = menunggu.reduce((sum, r) => sum + Number(r.dataset.nominal || 0), 0);

        if (kpiMenunggu) kpiMenunggu.textContent = String(menunggu.length);
        if (kpiDisetujui) kpiDisetujui.textContent = String(disetujui.length);
        if (kpiNominal) kpiNominal.textContent = formatRupiah(totalPending);
    };

    const filterRows = () => {
        const q = (searchEl?.value || '').trim().toLowerCase();
        const st = (statusEl?.value || 'all').toLowerCase();
        let visible = 0;

        tbody?.querySelectorAll('tr[data-row]').forEach((tr) => {
            const matchQ = !q || tr.textContent.toLowerCase().includes(q);
            const matchSt = st === 'all' || (tr.dataset.status || '') === st;
            const show = matchQ && matchSt;
            tr.hidden = !show;
            if (show) visible += 1;
        });

        const empty = root.querySelector('[data-pjm-empty]');
        if (empty) empty.hidden = visible > 0;
    };

    const updateStatus = (tr, nextStatus, note = '') => {
        tr.dataset.status = nextStatus;
        const pill = tr.querySelector('[data-pjm-pill]');
        if (pill) {
            pill.className = `pjm-pill pjm-pill--${nextStatus}`;
            pill.textContent = nextStatus.charAt(0).toUpperCase() + nextStatus.slice(1);
        }
        const noteEl = tr.querySelector('[data-pjm-note]');
        if (noteEl) {
            noteEl.textContent = note ? `Catatan: ${note}` : '';
            noteEl.hidden = !note;
        }
        recalcKpi();
        filterRows();
        toast(`Pengajuan ${tr.dataset.kode} (${tr.dataset.petani}) ditandai ${nextStatus}.`);
    };

    const openModal = (m) => {
        if (!m) return;
        m.classList.add('is-open');
        m.setAttribute('aria-hidden', 'false');
    };

    const closeModals = () => {
        [detailModal, rejectModal].forEach((m) => {
            if (!m) return;
            m.classList.remove('is-open');
            m.setAttribute('aria-hidden', 'true');
        });
    };

    tbody?.addEventListener('click', (e) => {
        const tr = e.target.closest('tr[data-row]');
        if (!tr) return;
        activeRow = tr;

        if (e.target.closest('[data-pjm-approve]')) {
            updateStatus(tr, 'disetujui');
        } else if (e.target.closest('[data-pjm-reject]')) {
            if (rejectTargetLabel) rejectTargetLabel.textContent = `${tr.dataset.kode} — ${tr.dataset.petani}`;
            openModal(rejectModal);
        } else if (e.target.closest('[data-pjm-detail]')) {
            const nominal = Number(tr.dataset.nominal || 0);
            const tenor = Number(tr.dataset.tenor || 1);
            const estimasiBunga = Math.round(nominal * 0.02 * tenor);
            if (detailBody) {
                detailBody.innerHTML = `
                    <p><strong>Kode:</strong> ${tr.dataset.kode}</p>
                    <p><strong>Petani:</strong> ${tr.dataset.petani} (${tr.dataset.blok})</p>
                    <p><strong>Nominal:</strong> ${formatRupiah(nominal)}</p>
                    <p><strong>Tenor:</strong> ${tenor} bulan</p>
                    <p><strong>Estimasi Bunga (2%/bln flat):</strong> ${formatRupiah(estimasiBunga)}</p>
                    <p><strong>Tujuan:</strong> ${tr.dataset.tujuan || '-'}</p>
                    <p><strong>Status:</strong> ${tr.dataset.status}</p>
                `;
            }
            openModal(detailModal);
        }
    });

    rejectForm?.addEventListener('submit', (e) => {
        e.preventDefault();
        if (!activeRow) return;
        const alasan = new FormData(rejectForm).get('alasan')?.toString().trim() || 'Melebihi batas potongan panen';
        updateStatus(activeRow, 'ditolak', alasan);
        rejectForm.reset();
        closeModals();
    });

    document.querySelectorAll('[data-pjm-close]').forEach((btn) => btn.addEventListener('click', closeModals));
    [detailModal, rejectModal].forEach((m) => m?.addEventListener('click', (e) => {
        if (e.target === m) closeModals();
    }));

    searchEl?.addEventListener('input', filterRows);
    statusEl?.addEventListener('change', filterRows);
    resetEl?.addEventListener('click', () => {
        if (searchEl) searchEl.value = '';
        if (statusEl) statusEl.value = 'all';
        filterRows();
        toast('Filter pinjaman direset.');
    });

    recalcKpi();
})();