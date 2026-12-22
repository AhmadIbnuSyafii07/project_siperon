(() => {
    const root = document.querySelector('[data-config-app]');
    if (!root) return;
    const form = document.getElementById('cfgForm');
    const preview = document.getElementById('cfgJsonPreview');
    const copyBtn = root.querySelector('[data-cfg-copy]');
    const toastWrap = document.getElementById('cfgToastWrap');

    const toast = (msg) => {
        if (!toastWrap) return;
        const el = document.createElement('div'); el.className = 'cfg-toast'; el.textContent = msg;
        toastWrap.appendChild(el); setTimeout(() => el.remove(), 2600);
    };

    const payload = () => ({
        nama_peron: form?.elements.nama_peron.value || '',
        zona_waktu: form?.elements.zona_waktu.value || 'Asia/Jakarta',
        auto_potong_pinjaman: Boolean(form?.elements.auto_potong.checked),
        mode_maintenance: Boolean(form?.elements.maintenance.checked),
    });

    const sync = () => { if (preview) preview.textContent = JSON.stringify(payload(), null, 2); };

    form?.addEventListener('input', sync);
    form?.addEventListener('change', sync);
    form?.addEventListener('submit', (e) => { e.preventDefault(); sync(); toast('Konfigurasi diperbarui (pratinjau aktif).'); });
    copyBtn?.addEventListener('click', async () => {
        try { await navigator.clipboard.writeText(preview?.textContent || ''); toast('JSON konfigurasi disalin.'); }
        catch { toast('Gagal menyalin otomatis.'); }
    });
    sync();
})();