<div id="modalEdit" class="tbs-modal-backdrop" role="dialog" aria-modal="true" aria-labelledby="modalEditTitle">
    <div class="tbs-modal">
        <div class="tbs-modal__header">
            <div>
                <h2 id="modalEditTitle" class="tbs-modal__title">Edit Harga TBS</h2>
                <p id="editSubtitle" class="tbs-modal__subtitle">Terakhir diubah oleh Admin.</p>
            </div>
            <button type="button" class="tbs-modal__close" aria-label="Tutup" data-close-modal="modalEdit">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M18 6 6 18M6 6l12 12" />
                </svg>
            </button>
        </div>

        <form
            id="formEditHarga"
            method="POST"
            data-tbs-form
            data-mode="edit"
            data-harga-sebelumnya="0"
        >
            @csrf
            @method('PUT')

            <div class="tbs-field">
                <label for="editTanggal" class="tbs-label">Tanggal berlaku</label>
                <input id="editTanggal" type="date" name="tanggal" class="tbs-input" required>
            </div>

            <div class="tbs-field">
                <label for="editHargaDisplay" class="tbs-label">Harga per kg</label>
                <div class="tbs-input-group">
                    <span class="tbs-input-group__prefix">Rp</span>
                    <input
                        id="editHargaDisplay"
                        type="text"
                        inputmode="numeric"
                        class="tbs-input-group__field"
                        data-rupiah-input
                        required
                    >
                </div>
                <input type="hidden" name="harga_per_kg" value="">
            </div>

            <div class="tbs-estimate-box">
                <div>
                    <div class="tbs-estimate-box__label">Harga sebelumnya</div>
                    <div class="tbs-estimate-box__value" data-edit-prev>Rp0</div>
                </div>
                <div>
                    <div class="tbs-estimate-box__label">Harga baru</div>
                    <div class="tbs-estimate-box__value" data-edit-next>Rp0</div>
                </div>
                <div>
                    <div class="tbs-estimate-box__label">Perubahan</div>
                    <div class="tbs-estimate-box__value" data-edit-diff>-</div>
                </div>
            </div>

            <div class="tbs-field">
                <label for="editCatatan" class="tbs-label">Catatan</label>
                <textarea id="editCatatan" name="catatan" rows="2" maxlength="150" class="tbs-textarea"></textarea>
            </div>

            <div class="tbs-field">
                <label for="editAlasan" class="tbs-label">Alasan perubahan (wajib, tercatat di log)</label>
                <input
                    id="editAlasan"
                    type="text"
                    name="alasan"
                    minlength="5"
                    maxlength="255"
                    class="tbs-input"
                    placeholder="Koreksi harga sesuai pabrik"
                    required
                >
            </div>

            <div class="tbs-modal__footer">
                <button type="button" class="tbs-btn tbs-btn--outline" data-close-modal="modalEdit">Batal</button>
                <button type="submit" class="tbs-btn tbs-btn--primary" disabled>Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>