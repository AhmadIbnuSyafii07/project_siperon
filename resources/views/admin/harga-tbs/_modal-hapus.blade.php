<div id="modalHapus" class="tbs-modal-backdrop tbs-modal-backdrop--hapus" role="dialog" aria-modal="true" aria-labelledby="hapusTitle">
    <div class="tbs-modal tbs-modal--sm">
        <div class="tbs-modal__header">
            <div>
                <div class="tbs-warn-icon" aria-hidden="true">
                    <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M12 9v4M12 17h.01" />
                        <path d="M10.29 3.86 1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z" />
                    </svg>
                </div>
                <h2 id="hapusTitle" class="tbs-modal__title">Hapus harga?</h2>
                <p id="hapusDesc" class="tbs-modal__subtitle"></p>
            </div>
            <button type="button" class="tbs-modal__close" aria-label="Tutup" data-close-modal="modalHapus">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M18 6 6 18M6 6l12 12" />
                </svg>
            </button>
        </div>

        <div id="hapusActiveWarning" class="tbs-field-error" style="margin-bottom:14px;" hidden>
            Harga aktif tidak bisa dihapus. Tambahkan harga baru terlebih dahulu.
        </div>

        <form id="formHapusHarga" method="POST" data-tbs-form data-mode="hapus" data-is-active="0">
            @csrf
            @method('DELETE')

            <div class="tbs-field">
                <label for="hapusAlasan" class="tbs-label">Alasan penghapusan (wajib)</label>
                <input
                    id="hapusAlasan"
                    type="text"
                    name="alasan"
                    minlength="5"
                    maxlength="255"
                    class="tbs-input"
                    placeholder="Salah input tanggal"
                    required
                >
            </div>

            <div class="tbs-modal__footer">
                <button type="button" class="tbs-btn tbs-btn--outline" data-close-modal="modalHapus">Batal</button>
                <button type="submit" class="tbs-btn tbs-btn--danger" disabled>Ya, Hapus Harga</button>
            </div>
        </form>
    </div>
</div>