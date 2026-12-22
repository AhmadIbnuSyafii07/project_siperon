<div id="modalTambah" class="tbs-modal-backdrop" role="dialog" aria-modal="true" aria-labelledby="modalTambahTitle">
    <div class="tbs-modal">
        <div class="tbs-modal__header">
            <div>
                <h2 id="modalTambahTitle" class="tbs-modal__title">Input Harga Terbaru</h2>
                <p class="tbs-modal__subtitle">Harga berlaku untuk semua pembelian TBS pada tanggal tersebut.</p>
            </div>
            <button type="button" class="tbs-modal__close" aria-label="Tutup" data-close-modal="modalTambah">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M18 6 6 18M6 6l12 12" />
                </svg>
            </button>
        </div>

        <form
            id="formTambahHarga"
            action="{{ route('admin.harga-tbs.store') }}"
            method="POST"
            data-tbs-form
            data-mode="tambah"
            data-harga-kemarin="{{ $hargaAktif?->harga_per_kg ?? 0 }}"
        >
            @csrf

            <div class="tbs-field">
                <label for="tambahTanggal" class="tbs-label">Tanggal berlaku</label>
                <input
                    id="tambahTanggal"
                    type="date"
                    name="tanggal"
                    class="tbs-input @error('tanggal') is-invalid @enderror"
                    value="{{ old('tanggal', now()->toDateString()) }}"
                    required
                >
                @error('tanggal')
                    <div class="tbs-field-error">
                        {{ $message }}
                        @if ($duplicateHarga)
                            Pilih tanggal lain atau edit data yang ada.
                        @endif
                    </div>
                @enderror
            </div>

            <div class="tbs-field">
                <label for="tambahHargaDisplay" class="tbs-label">Harga per kg</label>
                <div class="tbs-input-group @error('harga_per_kg') is-invalid @enderror">
                    <span class="tbs-input-group__prefix">Rp</span>
                    <input
                        id="tambahHargaDisplay"
                        type="text"
                        inputmode="numeric"
                        class="tbs-input-group__field"
                        data-rupiah-input
                        placeholder="3.100"
                        required
                    >
                </div>
                <input type="hidden" name="harga_per_kg" value="{{ old('harga_per_kg') }}">
                @error('harga_per_kg')
                    <div class="tbs-field-error">{{ $message }}</div>
                @enderror

                <div class="tbs-presets">
                    <button type="button" class="tbs-chip tbs-chip--indigo-soft" data-preset-harga="2850">Rp2.850</button>
                    <button type="button" class="tbs-chip tbs-chip--indigo-soft" data-preset-harga="{{ $hargaKemarin ?? 3000 }}">
                        Rp{{ number_format($hargaKemarin ?? 3000, 0, ',', '.') }} (kemarin)
                    </button>
                    <button type="button" class="tbs-chip tbs-chip--indigo-soft" data-preset-harga="3100">Rp3.100</button>
                </div>
            </div>

            <div class="tbs-estimate-box">
                <div>
                    <div class="tbs-estimate-box__label">Estimasi 100 kg</div>
                    <div class="tbs-estimate-box__value" data-est-100>Rp0</div>
                </div>
                <div>
                    <div class="tbs-estimate-box__label">Estimasi 1 ton</div>
                    <div class="tbs-estimate-box__value" data-est-1000>Rp0</div>
                </div>
                <div>
                    <div class="tbs-estimate-box__label">
                        {{ $errors->has('tanggal') && $duplicateHarga ? 'Selisih dari Rp' . number_format($duplicateHarga->harga_per_kg, 0, ',', '.') : 'Selisih dari kemarin' }}
                    </div>
                    <div class="tbs-estimate-box__value" data-diff-ref>-</div>
                </div>
            </div>

            <div class="tbs-field">
                <label for="tambahCatatan" class="tbs-label">Catatan (opsional)</label>
                <textarea
                    id="tambahCatatan"
                    name="catatan"
                    rows="2"
                    maxlength="150"
                    class="tbs-textarea @error('catatan') is-invalid @enderror"
                    placeholder="Mengikuti harga pabrik"
                >{{ old('catatan') }}</textarea>
                @error('catatan')
                    <div class="tbs-field-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="tbs-modal__footer">
                <button type="button" class="tbs-btn tbs-btn--outline" data-close-modal="modalTambah">Batal</button>
                @if ($errors->has('tanggal') && $duplicateHarga)
                    <button type="button" class="tbs-btn tbs-btn--outline" data-edit-duplicate-date>
                        Edit Data Tanggal Ini
                    </button>
                @endif
                <button type="submit" class="tbs-btn tbs-btn--primary">Simpan Harga</button>
            </div>
        </form>
    </div>
</div>