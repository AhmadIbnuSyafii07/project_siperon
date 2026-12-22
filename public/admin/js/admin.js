document.addEventListener('DOMContentLoaded', () => {
    const searchInput = document.querySelector('[data-admin-search]');
    if (searchInput) {
        searchInput.addEventListener('input', (event) => {
            const keyword = event.target.value.trim().toLowerCase();
            document.querySelectorAll('[data-searchable-row]').forEach((row) => {
                row.style.display = row.textContent.toLowerCase().includes(keyword) ? '' : 'none';
            });
        });
    }

    document.querySelectorAll('[data-confirm-action]').forEach((button) => {
        button.addEventListener('click', (event) => {
            const msg = button.getAttribute('data-confirm-action') || 'Lanjutkan aksi ini?';
            if (!window.confirm(msg)) {
                event.preventDefault();
            }
        });
    });
});

/* ==========================================================================
 * SiPeron — JavaScript Murni Modul Harga TBS Harian (Admin)
 * File      : public/js/harga-tbs.js
 * ========================================================================== */
(() => {
    'use strict';

    const state = {
        lastTrigger: null,
        activeModalId: null,
        searchTimer: null,
    };

    const prefersReducedMotion = () =>
        window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    const formatRupiah = (amount) => {
        const number = Number(amount);
        if (!Number.isFinite(number)) return 'Rp0';
        const formatted = new Intl.NumberFormat('id-ID', { maximumFractionDigits: 0 }).format(Math.round(number));
        return `Rp${formatted}`;
    };

    const parseRupiah = (text) => {
        const digits = String(text || '').replace(/\D+/g, '');
        return digits ? Number.parseInt(digits, 10) : 0;
    };

    const getFocusableElements = (container) => {
        if (!container) return [];
        return Array.from(
            container.querySelectorAll(
                'button:not([disabled]), [href], input:not([disabled]), select:not([disabled]), textarea:not([disabled]), [tabindex]:not([tabindex="-1"])'
            )
        ).filter((el) => el.offsetParent !== null);
    };

    const showToast = (message, type = 'success') => {
        const container = document.getElementById('tbsToastContainer');
        if (!container || !message) return;

        const toast = document.createElement('div');
        toast.className = `tbs-toast tbs-toast--${type}`;
        toast.setAttribute('role', 'status');

        const text = document.createElement('span');
        text.textContent = message;

        const closeBtn = document.createElement('button');
        closeBtn.type = 'button';
        closeBtn.className = 'tbs-modal__close';
        closeBtn.style.width = '32px';
        closeBtn.style.height = '32px';
        closeBtn.setAttribute('aria-label', 'Tutup notifikasi');
        closeBtn.textContent = '×';

        const bar = document.createElement('div');
        bar.className = 'tbs-toast__bar';

        const removeToast = () => {
            toast.style.opacity = '0';
            setTimeout(() => toast.remove(), 200);
        };

        closeBtn.addEventListener('click', removeToast);
        toast.append(text, closeBtn, bar);
        container.appendChild(toast);

        window.setTimeout(removeToast, 4000);
    };

    const openModal = (id, triggerEl = null) => {
        const backdrop = document.getElementById(id);
        if (!backdrop) return;

        state.lastTrigger = triggerEl || document.activeElement;
        state.activeModalId = id;
        backdrop.classList.add('is-open');
        document.body.style.overflow = 'hidden';

        const modal = backdrop.querySelector('.tbs-modal');
        const focusables = getFocusableElements(modal);

        window.requestAnimationFrame(() => {
            if (id === 'modalHapus') {
                const batalBtn = modal?.querySelector('[data-close-modal="modalHapus"]');
                if (batalBtn) {
                    batalBtn.focus();
                    return;
                }
            }
            if (focusables.length > 0) {
                focusables[0].focus();
            }
        });
    };

    const closeModal = (id) => {
        const targetId = id || state.activeModalId;
        if (!targetId) return;
        const backdrop = document.getElementById(targetId);
        if (!backdrop) return;

        backdrop.classList.remove('is-open');
        if (state.activeModalId === targetId) {
            state.activeModalId = null;
        }

        if (!document.querySelector('.tbs-modal-backdrop.is-open')) {
            document.body.style.overflow = '';
        }

        if (state.lastTrigger && typeof state.lastTrigger.focus === 'function') {
            window.requestAnimationFrame(() => state.lastTrigger.focus());
        }
    };

    const updateEstimasi = (form) => {
        if (!form) return;
        const priceInput = form.querySelector('[data-rupiah-input]');
        const est100 = form.querySelector('[data-est-100]');
        const est1000 = form.querySelector('[data-est-1000]');
        const diffEl = form.querySelector('[data-diff-ref]');

        const harga = parseRupiah(priceInput?.value);
        if (est100) est100.textContent = formatRupiah(harga * 100);
        if (est1000) est1000.textContent = formatRupiah(harga * 1000);

        if (diffEl) {
            const ref = Number(form.dataset.hargaKemarin || 0);
            const diff = harga - ref;
            diffEl.classList.remove('is-positive', 'is-negative');

            if (!harga || !ref) {
                diffEl.textContent = '-';
            } else if (diff > 0) {
                diffEl.textContent = `+${formatRupiah(diff)}`;
                diffEl.classList.add('is-positive');
            } else if (diff < 0) {
                diffEl.textContent = `-${formatRupiah(Math.abs(diff))}`;
                diffEl.classList.add('is-negative');
            } else {
                diffEl.textContent = 'Rp0';
            }
        }
    };

    const updateEditComparison = (form) => {
        if (!form) return;
        const prev = Number(form.dataset.hargaSebelumnya || 0);
        const current = parseRupiah(form.querySelector('[data-rupiah-input]')?.value);
        const prevEl = form.querySelector('[data-edit-prev]');
        const nextEl = form.querySelector('[data-edit-next]');
        const diffEl = form.querySelector('[data-edit-diff]');

        if (prevEl) prevEl.textContent = formatRupiah(prev);
        if (nextEl) nextEl.textContent = formatRupiah(current);

        if (diffEl) {
            diffEl.classList.remove('is-positive', 'is-negative');
            const diff = current - prev;
            if (prev > 0 && current > 0) {
                const pct = ((diff / prev) * 100).toFixed(1).replace('.', ',');
                if (diff > 0) {
                    diffEl.textContent = `+${formatRupiah(diff)} (${pct}%)`;
                    diffEl.classList.add('is-positive');
                } else if (diff < 0) {
                    diffEl.textContent = `-${formatRupiah(Math.abs(diff))} (${Math.abs(Number(pct.replace(',', '.'))).toFixed(1).replace('.', ',')}%)`;
                    diffEl.classList.add('is-negative');
                } else {
                    diffEl.textContent = 'Rp0 (0,0%)';
                }
            } else {
                diffEl.textContent = '-';
            }
        }
    };

    const setFieldError = (input, message) => {
        if (!input) return;
        const wrapper = input.closest('.tbs-input-group') || input;
        const field = input.closest('.tbs-field');
        let errorEl = field?.querySelector('.tbs-field-error[data-client-error]');

        if (message) {
            input.setAttribute('aria-invalid', 'true');
            wrapper.classList.add('is-invalid');
            if (!errorEl && field) {
                errorEl = document.createElement('div');
                errorEl.className = 'tbs-field-error';
                errorEl.dataset.clientError = '1';
                field.appendChild(errorEl);
            }
            if (errorEl) errorEl.textContent = message;
        } else {
            input.removeAttribute('aria-invalid');
            wrapper.classList.remove('is-invalid');
            if (errorEl) errorEl.remove();
        }
    };

    const validateForm = (form, showMessages = false) => {
        if (!form) return false;
        const mode = form.dataset.mode || 'tambah';
        const submitBtn = form.querySelector('button[type="submit"]');
        let valid = true;

        if (mode === 'hapus') {
            const isActive = form.dataset.isActive === '1';
            const reasonInput = form.querySelector('[name="alasan"]');
            const reasonVal = (reasonInput?.value || '').trim();
            if (isActive) valid = false;
            if (reasonVal.length < 5) {
                valid = false;
                if (showMessages) setFieldError(reasonInput, 'Alasan penghapusan minimal 5 karakter.');
            } else if (showMessages) {
                setFieldError(reasonInput, '');
            }
            if (submitBtn) submitBtn.disabled = !valid;
            return valid;
        }

        const tanggalInput = form.querySelector('[name="tanggal"]');
        const hargaInput = form.querySelector('[data-rupiah-input]');
        const hargaNum = parseRupiah(hargaInput?.value);

        if (!tanggalInput?.value) {
            valid = false;
            if (showMessages) setFieldError(tanggalInput, 'Tanggal berlaku wajib diisi.');
        } else if (showMessages) {
            setFieldError(tanggalInput, '');
        }

        if (hargaNum < 500 || hargaNum > 20000) {
            valid = false;
            if (showMessages) setFieldError(hargaInput, 'Harga per kg harus antara Rp500 sampai Rp20.000.');
        } else if (showMessages) {
            setFieldError(hargaInput, '');
        }

        if (mode === 'edit') {
            const reasonInput = form.querySelector('[name="alasan"]');
            const reasonVal = (reasonInput?.value || '').trim();
            const prev = Number(form.dataset.hargaSebelumnya || 0);
            const changed = hargaNum !== prev;

            if (reasonVal.length < 5) {
                valid = false;
                if (showMessages) setFieldError(reasonInput, 'Alasan perubahan minimal 5 karakter.');
            } else if (showMessages) {
                setFieldError(reasonInput, '');
            }

            if (!changed) valid = false;
        }

        if (submitBtn) submitBtn.disabled = !valid;
        return valid;
    };

    const renderChart = () => {
        const svg = document.getElementById('tbsTrendChart');
        if (!svg) return;

        let points = [];
        try {
            points = JSON.parse(svg.dataset.points || '[]');
        } catch {
            points = [];
        }
        if (!Array.isArray(points) || points.length === 0) return;

        const width = 640;
        const height = 220;
        const padLeft = 52;
        const padRight = 24;
        const padTop = 20;
        const padBottom = 26;

        const prices = points.map((p) => Number(p.harga_per_kg) || 0);
        const minVal = Math.min(...prices);
        const maxVal = Math.max(...prices);
        const span = Math.max(100, maxVal - minVal);

        const coords = points.map((p, idx) => {
            const x = points.length === 1
                ? (padLeft + width - padRight) / 2
                : padLeft + (idx / (points.length - 1)) * (width - padLeft - padRight);
            const ratio = (Number(p.harga_per_kg) - minVal) / span;
            const y = height - padBottom - ratio * (height - padTop - padBottom);
            return { x, y, label: p.tanggal_label, harga: p.harga_per_kg };
        });

        const linePath = coords.map((pt, i) => `${i === 0 ? 'M' : 'L'} ${pt.x.toFixed(1)} ${pt.y.toFixed(1)}`).join(' ');
        const areaPath = `${linePath} L ${coords[coords.length - 1].x.toFixed(1)} ${(height - padBottom).toFixed(1)} L ${coords[0].x.toFixed(1)} ${(height - padBottom).toFixed(1)} Z`;
        const last = coords[coords.length - 1];

        const gridLines = [0, 0.5, 1].map((t) => {
            const y = height - padBottom - t * (height - padTop - padBottom);
            const val = Math.round(minVal + t * span);
            return `
                <line x1="${padLeft}" y1="${y.toFixed(1)}" x2="${width - padRight}" y2="${y.toFixed(1)}" stroke="#E4E6F2" stroke-dasharray="4 4" />
                <text x="${padLeft - 10}" y="${(y + 4).toFixed(1)}" text-anchor="end" fill="#5B6088" font-size="11">${new Intl.NumberFormat('id-ID').format(val)}</text>
            `;
        }).join('');

        svg.innerHTML = `
            ${gridLines}
            <path class="tbs-chart-area" d="${areaPath}" />
            <path class="tbs-chart-line" d="${linePath}" />
            <circle class="tbs-chart-dot" cx="${last.x.toFixed(1)}" cy="${last.y.toFixed(1)}" r="6" />
        `;
    };

    const runCountUp = () => {
        const els = document.querySelectorAll('[data-countup]');
        els.forEach((el) => {
            const target = Number(el.dataset.countup || 0);
            const prefix = el.dataset.prefix || '';
            const suffix = el.dataset.suffix || '';
            if (prefersReducedMotion()) {
                el.textContent = `${prefix}${new Intl.NumberFormat('id-ID').format(target)}${suffix}`;
                return;
            }
            const duration = 900;
            const start = performance.now();
            const step = (now) => {
                const progress = Math.min(1, (now - start) / duration);
                const eased = 1 - Math.pow(1 - progress, 3);
                const current = Math.round(target * eased);
                el.textContent = `${prefix}${new Intl.NumberFormat('id-ID').format(current)}${suffix}`;
                if (progress < 1) window.requestAnimationFrame(step);
            };
            window.requestAnimationFrame(step);
        });
    };

    const filterTable = () => {
        const searchEl = document.getElementById('tbsSearchInput');
        const periodEl = document.getElementById('tbsPeriodSelect');
        const tbody = document.getElementById('tbsTableBody');
        if (!tbody) return;

        const query = (searchEl?.value || '').trim().toLowerCase();
        const days = Number(periodEl?.value || 30);
        const cutoff = new Date();
        cutoff.setDate(cutoff.getDate() - days);

        const rows = Array.from(tbody.querySelectorAll('tr[data-search]'));
        let visibleCount = 0;

        rows.forEach((row) => {
            const searchMatch = !query || row.dataset.search.includes(query);
            const isoDate = row.dataset.date || '';
            const rowDate = isoDate ? new Date(`${isoDate}T00:00:00`) : null;
            const periodMatch = !rowDate || Number.isNaN(rowDate.getTime()) || rowDate >= cutoff;
            const show = searchMatch && periodMatch;
            row.style.display = show ? '' : 'none';
            if (show) visibleCount += 1;
        });

        let emptyRow = tbody.querySelector('tr[data-empty-filter]');
        if (visibleCount === 0) {
            if (!emptyRow) {
                emptyRow = document.createElement('tr');
                emptyRow.dataset.emptyFilter = '1';
                emptyRow.innerHTML = '<td colspan="7" style="text-align:center;color:#5B6088;padding:24px;">Tidak ada data yang cocok</td>';
                tbody.appendChild(emptyRow);
            }
            emptyRow.style.display = '';
        } else if (emptyRow) {
            emptyRow.style.display = 'none';
        }
    };

    document.addEventListener('DOMContentLoaded', () => {
        renderChart();
        runCountUp();

        const flashEl = document.querySelector('[data-flash-success]');
        if (flashEl?.dataset.flashSuccess) {
            showToast(flashEl.dataset.flashSuccess, 'success');
        }

        const newRow = document.querySelector('#tbsTableBody tr[data-is-new="1"]');
        if (newRow) {
            newRow.classList.add('is-new');
        }

        document.querySelectorAll('form[data-tbs-form]').forEach((form) => {
            const hiddenHarga = form.querySelector('input[type="hidden"][name="harga_per_kg"]');
            const rupiahInput = form.querySelector('[data-rupiah-input]');
            if (hiddenHarga && rupiahInput && hiddenHarga.value) {
                rupiahInput.value = formatRupiah(hiddenHarga.value).replace(/^Rp/, '');
            }
            updateEstimasi(form);
            if (form.dataset.mode === 'edit') updateEditComparison(form);
            validateForm(form, false);
        });

        const openModalAttr = document.body.dataset.openModal;
        if (openModalAttr === 'tambah') {
            openModal('modalTambah');
            const modal = document.getElementById('modalTambah')?.querySelector('.tbs-modal');
            modal?.classList.add('is-shake');
            const invalidField = modal?.querySelector('[aria-invalid="true"], .is-invalid input') || modal?.querySelector('[name="tanggal"]');
            invalidField?.focus();
        }
    });

    document.addEventListener('click', (e) => {
        const openBtn = e.target.closest('[data-open-modal]');
        if (openBtn) {
            openModal(openBtn.dataset.openModal, openBtn);
            return;
        }

        const closeBtn = e.target.closest('[data-close-modal]');
        if (closeBtn) {
            closeModal(closeBtn.dataset.closeModal || state.activeModalId);
            return;
        }

        if (e.target.classList?.contains('tbs-modal-backdrop')) {
            closeModal(e.target.id);
            return;
        }

        const presetBtn = e.target.closest('[data-preset-harga]');
        if (presetBtn) {
            const form = presetBtn.closest('form');
            const rupiahInput = form?.querySelector('[data-rupiah-input]');
            const hiddenHarga = form?.querySelector('input[type="hidden"][name="harga_per_kg"]');
            const val = Number(presetBtn.dataset.presetHarga || 0);
            if (rupiahInput) {
                rupiahInput.value = new Intl.NumberFormat('id-ID').format(val);
            }
            if (hiddenHarga) hiddenHarga.value = String(val);
            updateEstimasi(form);
            validateForm(form, false);
            return;
        }

        const editBtn = e.target.closest('[data-edit-trigger]');
        if (editBtn) {
            const form = document.getElementById('formEditHarga');
            if (!form) return;
            form.action = editBtn.dataset.updateUrl;
            form.dataset.hargaSebelumnya = editBtn.dataset.hargaSebelumnya || editBtn.dataset.harga;
            form.querySelector('[name="tanggal"]').value = editBtn.dataset.tanggal || '';
            form.querySelector('[name="catatan"]').value = editBtn.dataset.catatan || '';
            form.querySelector('[name="alasan"]').value = '';
            const hiddenHarga = form.querySelector('input[type="hidden"][name="harga_per_kg"]');
            const rupiahInput = form.querySelector('[data-rupiah-input]');
            const hargaVal = Number(editBtn.dataset.harga || 0);
            if (hiddenHarga) hiddenHarga.value = String(hargaVal);
            if (rupiahInput) rupiahInput.value = new Intl.NumberFormat('id-ID').format(hargaVal);

            const subtitle = document.getElementById('editSubtitle');
            if (subtitle) {
                subtitle.textContent = `Terakhir diubah oleh ${editBtn.dataset.oleh || '-'}, ${editBtn.dataset.diubah || '-'}.`;
            }

            updateEditComparison(form);
            validateForm(form, false);
            openModal('modalEdit', editBtn);
            return;
        }

        const deleteBtn = e.target.closest('[data-delete-trigger]');
        if (deleteBtn) {
            const form = document.getElementById('formHapusHarga');
            if (!form) return;
            const isActive = deleteBtn.dataset.isActive === '1';
            form.action = deleteBtn.dataset.destroyUrl;
            form.dataset.isActive = isActive ? '1' : '0';
            form.querySelector('[name="alasan"]').value = '';

            document.getElementById('hapusTitle').textContent = `Hapus harga ${deleteBtn.dataset.tanggalLabel}?`;
            document.getElementById('hapusDesc').textContent =
                `Harga ${formatRupiah(deleteBtn.dataset.harga)}/kg akan dihapus dari riwayat. Transaksi yang sudah memakai harga ini tidak berubah. Tindakan ini tercatat di Log Aktivitas.`;

            const activeWarning = document.getElementById('hapusActiveWarning');
            if (activeWarning) activeWarning.hidden = !isActive;

            validateForm(form, false);
            openModal('modalHapus', deleteBtn);
            return;
        }

        const editDupBtn = e.target.closest('[data-edit-duplicate-date]');
        if (editDupBtn) {
            const tanggalVal = document.querySelector('#formTambahHarga [name="tanggal"]')?.value;
            const row = document.querySelector(`#tbsTableBody tr[data-date="${tanggalVal}"] [data-edit-trigger]`);
            closeModal('modalTambah');
            if (row) {
                row.click();
            } else {
                openModal('modalEdit');
            }
            return;
        }

        const copyBtn = e.target.closest('[data-copy-info]');
        if (copyBtn) {
            const text = copyBtn.dataset.copyInfo || '';
            if (!text) return;
            navigator.clipboard?.writeText(text).then(
                () => showToast('Tersalin', 'success'),
                () => showToast('Gagal menyalin ke clipboard', 'error')
            );
        }
    });

    document.addEventListener('input', (e) => {
        const rupiahInput = e.target.closest('[data-rupiah-input]');
        if (rupiahInput) {
            const raw = parseRupiah(rupiahInput.value);
            const formatted = raw > 0 ? new Intl.NumberFormat('id-ID').format(raw) : '';
            rupiahInput.value = formatted;
            const form = rupiahInput.closest('form');
            const hiddenHarga = form?.querySelector('input[type="hidden"][name="harga_per_kg"]');
            if (hiddenHarga) hiddenHarga.value = raw > 0 ? String(raw) : '';
            updateEstimasi(form);
            if (form?.dataset.mode === 'edit') updateEditComparison(form);
            validateForm(form, false);
            return;
        }

        const formField = e.target.closest('form[data-tbs-form] :is(input, textarea, select)');
        if (formField) {
            validateForm(formField.closest('form'), false);
            return;
        }

        if (e.target.id === 'tbsSearchInput') {
            clearTimeout(state.searchTimer);
            state.searchTimer = window.setTimeout(filterTable, 250);
        }
    });

    document.addEventListener('change', (e) => {
        if (e.target.id === 'tbsPeriodSelect') {
            filterTable();
        }
    });

    document.addEventListener('submit', (e) => {
        const form = e.target.closest('form[data-tbs-form]');
        if (!form) return;

        if (!validateForm(form, true)) {
            e.preventDefault();
            form.closest('.tbs-modal')?.classList.remove('is-shake');
            void form.closest('.tbs-modal')?.offsetWidth;
            form.closest('.tbs-modal')?.classList.add('is-shake');
            return;
        }

        const submitBtn = form.querySelector('button[type="submit"]');
        if (submitBtn) {
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<span class="tbs-spinner" aria-hidden="true"></span><span>Menyimpan...</span>';
        }
    });

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && state.activeModalId) {
            e.preventDefault();
            closeModal(state.activeModalId);
            return;
        }

        if (e.key === 'Tab' && state.activeModalId) {
            const modal = document.getElementById(state.activeModalId)?.querySelector('.tbs-modal');
            const focusables = getFocusableElements(modal);
            if (focusables.length === 0) return;
            const first = focusables[0];
            const last = focusables[focusables.length - 1];

            if (e.shiftKey && document.activeElement === first) {
                e.preventDefault();
                last.focus();
            } else if (!e.shiftKey && document.activeElement === last) {
                e.preventDefault();
                first.focus();
            }
        }
    });
})();