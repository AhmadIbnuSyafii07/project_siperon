(() => {
    const root = document.querySelector('[data-pengumuman-app]');
    if (!root) return;
    const grid = root.querySelector('[data-png-grid]');
    const modal = document.getElementById('pngModal');
    const form = document.getElementById('pngForm');
    const toastWrap = document.getElementById('pngToastWrap');

    const toast = (msg) => {
        if (!toastWrap) return;
        const el = document.createElement('div');
        el.className = 'png-toast';
        el.textContent = msg;
        toastWrap.appendChild(el);
        setTimeout(() => el.remove(), 2800);
    };

    const sortPinned = () => {
        const cards = Array.from(grid?.querySelectorAll('.png-card') || []);
        cards.sort((a, b) => Number(b.dataset.pinned === '1') - Number(a.dataset.pinned === '1'));
        cards.forEach((c) => grid?.appendChild(c));
    };

    root.querySelector('[data-png-open]')?.addEventListener('click', () => { form?.reset(); modal?.classList.add('is-open'); });
    document.querySelectorAll('[data-png-close]').forEach((b) => b.addEventListener('click', () => modal?.classList.remove('is-open')));
    modal?.addEventListener('click', (e) => { if (e.target === modal) modal.classList.remove('is-open'); });
    document.addEventListener('keydown', (e) => { if (e.key === 'Escape') modal?.classList.remove('is-open'); });

    grid?.addEventListener('click', (e) => {
        const card = e.target.closest('.png-card');
        if (!card) return;
        if (e.target.closest('[data-png-pin]')) {
            const pinned = card.dataset.pinned === '1' ? '0' : '1';
            card.dataset.pinned = pinned;
            card.classList.toggle('is-pinned', pinned === '1');
            sortPinned();
            toast(pinned === '1' ? 'Pengumuman disematkan.' : 'Semat pengumuman dilepas.');
        } else if (e.target.closest('[data-png-del]')) {
            card.remove();
            toast('Pengumuman dihapus.');
        }
    });

    form?.addEventListener('submit', (e) => {
        e.preventDefault();
        const d = Object.fromEntries(new FormData(form).entries());
        const card = document.createElement('article');
        card.className = 'png-card';
        card.dataset.pinned = '0';
        card.innerHTML = `
            <div style="display:flex;justify-content:space-between;align-items:center"><span class="png-tag">${d.target}</span><span style="font-size:11px;color:var(--png-muted)">Baru saja</span></div>
            <h3 style="margin:0;font-size:16px">${d.judul}</h3>
            <p style="margin:0;font-size:13px;color:var(--png-muted);line-height:1.6">${d.isi}</p>
            <div style="display:flex;gap:8px;margin-top:auto">
                <button type="button" class="png-btn" data-png-pin>Sematkan</button>
                <button type="button" class="png-btn" data-png-del>Hapus</button>
            </div>
        `;
        grid?.prepend(card);
        modal?.classList.remove('is-open');
        toast('Pengumuman baru dipublikasikan.');
    });
    sortPinned();
})();