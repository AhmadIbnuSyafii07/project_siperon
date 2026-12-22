(() => {
    const root = document.querySelector('[data-log-app]');
    if (!root) return;
    const search = root.querySelector('[data-log-search]');
    const level = root.querySelector('[data-log-level]');
    const exportBtn = root.querySelector('[data-log-export]');
    const toastWrap = document.getElementById('logToastWrap');

    const toast = (msg) => {
        if (!toastWrap) return;
        const el = document.createElement('div'); el.className = 'log-toast'; el.textContent = msg;
        toastWrap.appendChild(el); setTimeout(() => el.remove(), 2600);
    };

    const filter = () => {
        const q = (search?.value || '').trim().toLowerCase();
        const lv = level?.value || 'all';
        root.querySelectorAll('.log-item').forEach((el) => {
            el.hidden = !((!q || el.textContent.toLowerCase().includes(q)) && (lv === 'all' || el.dataset.level === lv));
        });
    };

    search?.addEventListener('input', filter);
    level?.addEventListener('change', filter);
    exportBtn?.addEventListener('click', () => {
        const rows = Array.from(root.querySelectorAll('.log-item')).filter((el) => !el.hidden);
        const csv = ['Waktu,Aktor,Level,Aksi', ...rows.map((r) => [r.dataset.waktu, r.dataset.aktor, r.dataset.level, r.dataset.aksi].map((v) => `"${String(v).replaceAll('"','""')}"`).join(','))];
        const blob = new Blob([csv.join('\n')], { type: 'text/csv;charset=utf-8;' });
        const url = URL.createObjectURL(blob);
        const a = document.createElement('a'); a.href = url; a.download = 'log-aktivitas-siperon.csv'; a.click();
        URL.revokeObjectURL(url);
        toast('Log aktivitas diekspor ke CSV.');
    });
})();