(() => {
    const app = document.querySelector('[data-antrean-booking]');
    if (!app) return;

    const toast = (msg) => {
        if (typeof window.opToast === 'function') return window.opToast(msg);
    };

    const tbody = document.getElementById('abTbody');
    const searchInput = document.getElementById('abSearch');
    const globalSearch = document.getElementById('opGlobalSearch');
    const filterSelect = document.getElementById('abStatusFilter');
    const infoEl = document.getElementById('abInfo');

    const applyFilter = () => {
        const q = (searchInput?.value || globalSearch?.value || '').trim().toLowerCase();
        const stFilter = filterSelect?.value || 'all';
        let shown = 0;

        tbody?.querySelectorAll('tr[data-row]').forEach((tr) => {
            const st = tr.dataset.status || 'menunggu';
            const ok = (stFilter === 'all' || st === stFilter)
                && (!q || tr.textContent.toLowerCase().includes(q));
            tr.hidden = !ok;
            if (ok) shown += 1;
        });

        if (infoEl) infoEl.textContent = `Menampilkan ${shown} data`;
    };

    searchInput?.addEventListener('input', applyFilter);
    globalSearch?.addEventListener('input', applyFilter);
    filterSelect?.addEventListener('change', applyFilter);

    const modal = document.getElementById('abDetailStatusModal');
    const modalTitle = document.getElementById('abModalTitle');
    const modalForm = document.getElementById('abDetailStatusForm');
    const fieldPetani = document.getElementById('abFieldPetani');
    const fieldKebun = document.getElementById('abFieldKebun');
    const fieldTanggal = document.getElementById('abFieldTanggal');
    const fieldEstimasi = document.getElementById('abFieldEstimasi');
    const fieldStatus = document.getElementById('abFieldStatus');
    const urlTemplate = app.dataset.updateUrlTemplate || '';
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content || '';

    let activeRow = null;

    const openModal = (tr, focusStatus = false) => {
        activeRow = tr;
        if (modalTitle) modalTitle.textContent = `Detail & status booking · ${tr.dataset.tiket}`;
        if (fieldPetani) fieldPetani.value = tr.dataset.petani || '';
        if (fieldKebun) fieldKebun.value = tr.dataset.kebun || '';
        if (fieldTanggal) fieldTanggal.value = tr.dataset.tanggal || `23/12/2026 ${tr.dataset.jam || ''}`.trim();
        if (fieldEstimasi) fieldEstimasi.value = tr.dataset.tonase || '';
        if (fieldStatus) fieldStatus.value = tr.dataset.bookingStatus || 'terjadwal';
        modal?.classList.add('is-open');
        if (focusStatus) fieldStatus?.focus();
    };

    tbody?.addEventListener('click', (e) => {
        const tr = e.target.closest('tr[data-row]');
        const btn = e.target.closest('[data-action]');
        if (!tr || !btn) return;

        if (btn.dataset.action === 'detail') openModal(tr, false);
        if (btn.dataset.action === 'status') openModal(tr, true);
    });

    modalForm?.addEventListener('submit', async (e) => {
        e.preventDefault();
        if (!activeRow || !fieldStatus) return;

        const nextBookingStatus = fieldStatus.value;
        const tiket = activeRow.dataset.tiket;
        const endpoint = urlTemplate.replace('__TIKET__', encodeURIComponent(tiket));

        const mapUi = {
            terjadwal: ['menunggu', 'Terjadwal'],
            datang: ['diproses', 'Datang'],
            selesai: ['selesai', 'Selesai'],
            batal: ['batal', 'Batal'],
        };

        try {
            const res = await fetch(endpoint, {
                method: 'PATCH',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json',
                },
                body: JSON.stringify({ status: nextBookingStatus }),
            });
            if (!res.ok) throw new Error('Request failed');
            const data = await res.json();

            activeRow.dataset.bookingStatus = data.status_booking;
            activeRow.dataset.status = data.status_ui;
            const badge = activeRow.querySelector('.ab-badge');
            if (badge) {
                badge.className = `ab-badge ab-badge--${data.status_ui}`;
                badge.textContent = data.badge;
            }
        } catch {
            const [uiClass, label] = mapUi[nextBookingStatus] || ['menunggu', nextBookingStatus];
            activeRow.dataset.bookingStatus = nextBookingStatus;
            activeRow.dataset.status = uiClass;
            const badge = activeRow.querySelector('.ab-badge');
            if (badge) {
                badge.className = `ab-badge ab-badge--${uiClass}`;
                badge.textContent = label;
            }
        }

        modal?.classList.remove('is-open');
        applyFilter();
        toast(`Status ${tiket} diubah menjadi ${nextBookingStatus}.`);
    });
})();